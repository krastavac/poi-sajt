# POI – Prihvatilište odbačenih instrumenata

Sajt za [poi.in.co.rs](https://poi.in.co.rs). Obična HTML/CSS/JS stranica, formulari idu preko `send.php`.

## Kako se menja sajt

Izmeni fajl na GitHubu (ili pošalji izmenu na granu `main`). Server na svakih 5 minuta proveri repo i, ako ima nečeg novog, postavi sajt. Izmena je na sajtu najkasnije za 5 minuta.

## Fajlovi

| Fajl | Šta je |
| --- | --- |
| `index.html` | cela stranica |
| `css/style.css` | izgled; boje i fontovi su na vrhu kao promenljive |
| `js/main.js` | meni na telefonu, animacije, slanje formulara |
| `send.php` | prima prijave, šalje ih na netamobg@gmail.com i upisuje u `prijave.csv` na serveru |
| `.htaccess` | zabranjuje javni pristup fajlu `prijave.csv` |

## Kako radi postavljanje

- Na serveru (nalog `in`) skripta `~/bin/deploy-poi.sh` povlači repo u `~/poi-repo` i kopira ga u `~/public_html/poi.in.co.rs`.
- Pokreće je cron na 5 minuta; dnevnik je u `~/poi-deploy.log`.
- Server čita repo preko deploy ključa „cPanel server (poi.in.co.rs, samo čitanje)” u Settings → Deploy keys. Ključ može samo da čita.
