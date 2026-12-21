# POI – Prihvatilište odbačenih instrumenata

Sajt za [poi.in.co.rs](https://poi.in.co.rs). Obična HTML/CSS/JS stranica, formulari idu preko `send.php`.

## Kako se menja sajt

Izmeni fajl na GitHubu (ili pošalji izmenu na granu `main`). GitHub Action **Postavljanje na poi.in.co.rs** za minut-dva sam prebaci fajlove na server.

## Fajlovi

| Fajl | Šta je |
| --- | --- |
| `index.html` | cela stranica |
| `css/style.css` | izgled; boje i fontovi su na vrhu kao promenljive |
| `js/main.js` | meni na telefonu, animacije, slanje formulara |
| `send.php` | prima prijave, šalje ih na mejl i upisuje u `prijave.csv` na serveru |
| `.htaccess` | zabranjuje javni pristup fajlu `prijave.csv` |

## Podešavanje (jednom)

U repou, Settings → Secrets and variables → Actions, tri tajne:

- `FTP_SERVER` – adresa servera
- `FTP_USERNAME` – FTP nalog zaključan na folder poddomena
- `FTP_PASSWORD` – lozinka tog naloga
