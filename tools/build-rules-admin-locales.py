"""Merge reviewed rules UI/Manual translations and regenerate native catalogs."""
from pathlib import Path
import json,hashlib,subprocess
root=Path(__file__).resolve().parents[1]
en=json.loads((root/'tools/rules-admin-locales/en.json').read_text())
langs='en sk cs pl de nl fr es it pt da sv nb fi is lb ga mt el uk bg hr sl hu ro et lv lt'.split()
data={lang:json.loads((root/f'tools/rules-admin-locales/{lang}.json').read_text()) for lang in langs}
for lang,item in data.items():
 for group in ['labels','messages']:
  assert item[group].keys()==en[group].keys(),(lang,group)
  assert all(isinstance(v,str) and v.strip() for v in item[group].values()),lang
p=root/'tools/translations.json';catalog=json.loads(p.read_text());locales=list(next(iter(catalog.values())))
for key in en['labels']:
 catalog[key]={locale:data[{'no':'nb','en-ca':'en','fr-ca':'fr','fr-be':'fr','nl-be':'nl'}.get(locale,locale)]['labels'][key] for locale in locales}
p.write_text(json.dumps(dict(sorted(catalog.items())),ensure_ascii=False,indent=2)+'\n')
p=root/'tools/manual/settings.json';manual=json.loads(p.read_text())
manual['messages'].update(en['messages'])
for lang,item in data.items():
 manual['translations'][lang].update(item['messages'])
 manual.setdefault('manual_labels',{}).setdefault(lang,{}).update(item['labels'])
 for key in en['messages']:manual['translation_revisions'].setdefault(lang,{})[key]=hashlib.sha256(en['messages'][key].encode()).hexdigest()
manual['manual_labels']['is'].update({'Add new rule':'Bæta við nýrri reglu','Edit':'Breyta'})
fields=manual['modules'][root.name]['rules']
for name,label in [('@add_rule','Add new rule'),('@edit_rule','Edit'),('@back_rules','Back to rules')]:
 if not any(field['name']==name for field in fields):fields.append({'name':name,'label':label,'type':'action','default':None,'meaning':'field:'+name})
p.write_text(json.dumps(manual,ensure_ascii=False,indent=2)+'\n')
subprocess.run(['python3',str(root/'tools/build-translations.py')],check=True)
print('PASS rules UI and detailed Manual translations for28 languages /32 native catalogs')
