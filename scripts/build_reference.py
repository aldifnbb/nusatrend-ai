"""Build offline reference data. See docs/DATA.md for input names and sources."""
from collections import defaultdict
from pathlib import Path
import json, re, sys, math, zipfile, gzip

src = Path(sys.argv[1])
dest = Path(__file__).resolve().parents[1] / 'backend/resources/reference'

def encode(data):
    return json.dumps(data, ensure_ascii=False, separators=(',', ':')).encode()

def coords(lines, prefix):
    for line in lines:
        m = re.match(r"^\s*\('([\d.]+)','(.*?)',"+prefix+r"\s*([-.\d]+),\s*([-.\d]+),",line)
        if m and -12 < float(m[3]) < 7 and 94 < float(m[4]) < 142:
            yield m[1], [round(float(m[3]),5),round(float(m[4]),5)]

def read_sql(path):
    with path.open(encoding='utf-8') as f:
        yield from f

def areas():
    rows = {m[1]:m[2].replace("''","'").strip() for line in read_sql(src/'wilayah.sql')
            if (m:=re.match(r"^\('([\d.]+)','(.+)'\)[,;]",line))}
    rows.update({'31':'DKI Jakarta','34':'DI Yogyakarta'})
    centers = dict(coords(read_sql(src/'geo.sql'),"'.*?',"))
    for path in sorted((src/'kec').glob('*.sql')):
        centers.update(coords(read_sql(path),''))
    assert [sum(k.count('.')==n for k in rows) for n in range(4)]==[38,514,7285,83762]
    assert all(k in centers for k in rows if k.count('.') in (1,2))
    provinces = defaultdict(dict)
    for key,value in rows.items():
        parent = key.rpartition('.')[0]
        assert not parent or parent in rows
        sheet = key[:2] if parent else 'provinces'
        provinces[sheet][key] = [value, *centers.get(key,[])]
    for name, sheet in provinces.items():
        (dest/f'areas/{name}.json').write_bytes(encode(sheet))
    print('Regions:',len(rows),'centers:',len(centers))

def boundaries():
    """Pack an offline layer of simplified district outlines, indexed by bounding box."""
    index = []
    names = {}
    with (dest/'areas/outlines.gz').open('wb') as out:
        for path in sorted((src/'kec').glob('*.sql')):
            names.update(json.loads((dest/f'areas/{path.stem}.json').read_text(encoding='utf-8')))
            for line in read_sql(path):
                m = re.match(r"^\s*\('([\d.]+)','(.*?)',\s*([-.\d]+),\s*([-.\d]+),\s*'(.+?)'",line)
                if not m: continue
                code = m[1]
                shape = json.loads(m[5])
                polygons = shape if isinstance(shape[0][0][0],list) else [shape]
                rings = []
                for polygon in polygons:
                    # The outline is a visual landmark only. Drop tiny interior rings.
                    ring = [[round(y,5),round(x,5)] for y,x in polygon[0] if -12<y<7 and 94<x<142]
                    if len(ring)>2: rings.append(ring)
                if not rings:continue
                ys,xs = zip(*(point for ring in rings for point in ring))
                chunk = gzip.compress(encode([code,*names[code],rings]),mtime=0)
                index.append([min(ys),min(xs),max(ys),max(xs),out.tell(),len(chunk)])
                out.write(chunk)
    (dest/'areas/bounds.json').write_bytes(encode(index))
    print('District outlines:',len(index))

def places():
    # Concatenated gzip members allow direct lookup of 0.1 degree cells.
    cells = defaultdict(list)
    seen = set()
    with zipfile.ZipFile(src/'poi.zip') as archive, archive.open('points_of_interest.geojson') as data:
        for line in data:
            if not line.lstrip().startswith(b'{ "type": "Feature",'):continue
            feature=json.loads(line.strip().rstrip(b','))
            p=feature['properties']
            geom=feature['geometry']
            if not geom or geom['type']!='Point' or p['id'] in seen: continue
            kind=next((p[k] for k in ('shop','amenity','tourism') if p.get(k)),None)
            if not kind or not re.fullmatch(r'(node|way|relation)/\d+',p['id']):continue
            x,y=geom['coordinates'][:2]
            if not (-12 < y < 7 and 94 < x < 142):continue
            seen.add(p['id'])
            lat,lon=round(y,5),round(x,5)
            cell=f'{math.floor(lat*10)},{math.floor(lon*10)}'
            cells[cell].append([p['id'],lat,lon,kind,(p['name'] or p['name_id'] or '')[:100]])
    assert len(seen)>120000
    index={}
    with (dest/'places/points.ndjson.gz').open('wb') as out:
        for key,rows in sorted(cells.items()):
            chunk=gzip.compress(b''.join(encode(row)+b'\n' for row in rows),mtime=0)
            index[key]=[out.tell(),len(chunk)]
            out.write(chunk)
    (dest/'places/index.json').write_bytes(encode(index))
    print('Places:',len(seen),'cells:',len(index))

if __name__=='__main__':
    areas()
    boundaries()
    places()
