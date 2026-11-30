#!/usr/bin/env python3
"""Merge reviewed amount-limit and native coupon explanations without merchant configuration."""
from pathlib import Path
import json,hashlib,subprocess
root=Path(__file__).resolve().parents[1]
en=json.loads((root/'tools/amount-limit-locales/en.json').read_text())
langs='en sk cs de fr pl bg da el es et fi ga hr hu it lb lt lv mt nb nl pt ro sl sv uk is'.split()
data={lang:json.loads((root/('tools/amount-limit-locales/'+lang+'.json')).read_text()) for lang in langs}
for lang,d in data.items():
 for group in ['labels','messages']:
  assert d[group].keys()==en[group].keys(),(lang,group)
  assert all(isinstance(v,str) and v.strip() for v in d[group].values()),lang
p=root/'tools/translations.json';catalog=json.loads(p.read_text());locales=set(next(iter(catalog.values())))
old='First matching rule wins. Amounts use the shop default currency; the base includes tax and shipping. Cart discounts and split shipments are not supported.'
catalog.pop(old,None)
for label in en['labels']:
 catalog[label]={}
 for locale in sorted(locales):
  lang={'no':'nb','en-ca':'en','fr-ca':'fr','fr-be':'fr','nl-be':'nl'}.get(locale,locale)
  catalog[label][locale]=data[lang]['labels'][label]
p.write_text(json.dumps(dict(sorted(catalog.items())),ensure_ascii=False,indent=2)+'\n')
p=root/'tools/manual/settings.json';manual=json.loads(p.read_text())
for lang,d in data.items():
 manual['translations'][lang].update(d['messages'])
 for key in en['messages']:manual['translation_revisions'].setdefault(lang,{})[key]=hashlib.sha256(en['messages'][key].encode()).hexdigest()
manual['messages'].update(en['messages'])
p.write_text(json.dumps(manual,ensure_ascii=False,indent=2)+'\n')
subprocess.run(['python3',str(root/'tools/build-translations.py')],check=True)
print('PASS amount-limit/coupon labels for32 native locales and detailed Manual for28 languages')
