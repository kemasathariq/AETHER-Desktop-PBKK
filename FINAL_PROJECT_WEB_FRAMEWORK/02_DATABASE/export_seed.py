"""Regenerates database_seed.sql from the local SQLite database after `php artisan migrate:fresh --seed`.
Run from FINAL_PROJECT_WEB_FRAMEWORK:  python3 02_DATABASE/export_seed.py
User accounts are not exported, so no password hashes are written to the repository."""
import sqlite3

con = sqlite3.connect('01_SOURCE_CODE/aplikasi-web/database/database.sqlite')
con.row_factory = sqlite3.Row


def lit(v):
    if v is None:
        return 'null'
    if isinstance(v, (int, float)):
        return repr(v)
    return "'" + str(v).replace("'", "''") + "'"


out = ['-- AETHER Inventory: sample data (380 incidents, 5 assets and 20 actions from the AETHER case data,',
       '-- plus example spare part stock written for this project). Run after database_schema.sql.',
       '-- User accounts are NOT included. Create them with: php artisan db:seed (local) or insert your own hashed passwords.',
       '', 'begin;']
for t in ['categories', 'items', 'assets', 'incidents', 'stock_transactions', 'actions']:
    rows = con.execute(f'select * from {t} order by id').fetchall()
    cols = rows[0].keys()
    out.append(f'-- {t}: {len(rows)} rows')
    for i in range(0, len(rows), 50):
        vals = []
        for r in rows[i:i + 50]:
            cells = []
            for c in cols:
                if t == 'stock_transactions' and c == 'user_id':
                    cells.append("(select id from users where email='admin@aether.test')")
                elif t == 'incidents' and c == 'user_id':
                    cells.append('null')
                else:
                    cells.append(lit(r[c]))
            vals.append('(' + ','.join(cells) + ')')
        out.append(f'insert into "{t}" (' + ','.join(f'"{c}"' for c in cols) + ') values\n' + ',\n'.join(vals) + ';')
    out.append(f"select setval(pg_get_serial_sequence('{t}','id'), (select max(id) from \"{t}\"));")
out.append('commit;')
open('02_DATABASE/database_seed.sql', 'w').write('\n'.join(out) + '\n')
print('written', sum(1 for l in out if l.startswith('insert')), 'insert statements')
