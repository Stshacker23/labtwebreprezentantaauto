# 📧 Configurare Email pentru Comenzi — AutoElite

Urmează acești pași pentru a primi comenzile pe email. Este **gratuit** (până la 200 emailuri/lună).

---

## Pasul 1 — Creează cont EmailJS

1. Mergi la **https://emailjs.com** și creează un cont gratuit

---

## Pasul 2 — Adaugă un Email Service

1. În dashboard → **Email Services** → **Add New Service**
2. Alege **Gmail** (sau alt provider)
3. Conectează contul tău de email (cel pe care vrei să primești comenzile)
4. Copiază **Service ID** (ex: `service_abc123`)

---

## Pasul 3 — Creează un Template

1. În dashboard → **Email Templates** → **Create New Template**
2. Setează **Subject**: `🛒 Comandă nouă AutoElite — {{from_name}}`
3. Setează **Body** (HTML sau text):

```
Comandă nouă primită!

Nume client: {{from_name}}
Telefon: {{from_phone}}
Data: {{order_date}}

Produse comandate:
{{order_items}}

TOTAL: {{order_total}}
```

4. La **To Email** pune adresa ta de email unde vrei să primești comenzile
5. Salvează și copiază **Template ID** (ex: `template_xyz789`)

---

## Pasul 4 — Copiază Public Key

1. În dashboard → **Account** → **General** → **Public Key**
2. Copiază cheia (ex: `AbCdEfGhIjKlMnOp`)

---

## Pasul 5 — Actualizează js/cart.js

Deschide fișierul `js/cart.js` și înlocuiește primele 3 linii:

```javascript
const EMAILJS_SERVICE_ID  = 'service_abc123';    // ← ID-ul tău
const EMAILJS_TEMPLATE_ID = 'template_xyz789';   // ← ID-ul tău
const EMAILJS_PUBLIC_KEY  = 'AbCdEfGhIjKlMnOp'; // ← Cheia ta
```

---

## ✅ Gata!

Acum când un client completează comanda în coș, vei primi un email cu:
- Numele și telefonul clientului
- Lista produselor / serviciilor
- Totalul comenzii
- Data și ora

> **Notă:** Planul gratuit EmailJS permite 200 emailuri/lună. 
> Pentru mai mult, planul plătit costă ~$9/lună.
