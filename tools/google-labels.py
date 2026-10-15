"""Add translated Google-specific purpose labels to all bundled UI catalogs."""
import json
from pathlib import Path
root=Path(__file__).resolve().parents[1]
rows={
'en':('Send advertising user data to Google','Personalized advertising by Google'),
'fr':('Envoyer des données utilisateur publicitaires à Google','Publicité personnalisée par Google'),
'de':('Nutzerdaten für Werbung an Google senden','Personalisierte Werbung durch Google'),
'pl':('Przesyłanie danych użytkownika do Google w celach reklamowych','Spersonalizowane reklamy Google'),
'cs':('Odesílat údaje uživatelů Googlu pro reklamu','Personalizovaná reklama Google'),
'sk':('Odosielať údaje používateľov Googlu na reklamné účely','Personalizovaná reklama Google'),
'es':('Enviar datos de usuario a Google con fines publicitarios','Publicidad personalizada de Google'),
'it':('Inviare dati utente a Google per scopi pubblicitari','Pubblicità personalizzata di Google'),
'pt':('Enviar dados do utilizador à Google para publicidade','Publicidade personalizada da Google'),
'nl':('Gebruikersgegevens voor advertenties naar Google sturen','Gepersonaliseerde advertenties van Google'),
'lb':('Benotzerdonnéeë fir Reklammen u Google schécken','Personaliséiert Reklamme vu Google'),
'da':('Send brugerdata til Google til annoncering','Tilpasset annoncering fra Google'),
'sv':('Skicka användardata till Google för annonsering','Anpassad annonsering från Google'),
'nb':('Send brukerdata til Google for annonsering','Personlig tilpasset annonsering fra Google'),
'fi':('Lähetä käyttäjätietoja Googlelle mainontaa varten','Googlen personoitu mainonta'),
'uk':('Надсилати дані користувачів Google для реклами','Персоналізована реклама Google'),
'bg':('Изпращане на потребителски данни до Google за реклама','Персонализирана реклама от Google'),
'hr':('Slanje korisničkih podataka Googleu za oglašavanje','Personalizirano oglašavanje Googlea'),
'et':('Kasutajaandmete saatmine Google’ile reklaami jaoks','Google’i isikupärastatud reklaam'),
'el':('Αποστολή δεδομένων χρήστη στην Google για διαφήμιση','Εξατομικευμένη διαφήμιση από την Google'),
'hu':('Felhasználói adatok küldése a Google-nak hirdetéshez','Személyre szabott Google-hirdetések'),
'ga':('Sonraí úsáideora a sheoladh chuig Google le haghaidh fógraíochta','Fógraíocht phearsantaithe ó Google'),
'lv':('Lietotāju datu nosūtīšana Google reklāmas nolūkiem','Google personalizētā reklāma'),
'lt':('Naudotojų duomenų siuntimas Google reklamos tikslais','Google suasmeninta reklama'),
'mt':('Ibgħat dejta tal-utent lil Google għar-reklamar','Reklamar personalizzat minn Google'),
'ro':('Trimiterea datelor utilizatorului către Google pentru publicitate','Publicitate personalizată Google'),
'sl':('Pošiljanje uporabniških podatkov Googlu za oglaševanje','Googlovo prilagojeno oglaševanje')}
for locale, labels in rows.items():
 p=root/'translations'/f'{locale}.json'
 data=json.loads(p.read_text());data.update(ad_user_data=labels[0],ad_personalization=labels[1])
 p.write_text(json.dumps(data,ensure_ascii=False,indent=2)+'\n')
notices={
'en':'Google may use restricted measurement without cookies before you choose. Optional cookies remain disabled until you consent.',
'fr':'Google peut effectuer des mesures limitées sans cookies avant votre choix. Les cookies facultatifs restent désactivés sans votre consentement.',
'de':'Google kann vor Ihrer Auswahl eingeschränkt ohne Cookies messen. Optionale Cookies bleiben bis zu Ihrer Einwilligung deaktiviert.',
'pl':'Google może prowadzić ograniczone pomiary bez plików cookie przed wyborem. Opcjonalne pliki cookie pozostają wyłączone do czasu zgody.',
'cs':'Google může před vaší volbou provádět omezené měření bez cookies. Volitelné cookies zůstávají vypnuté do udělení souhlasu.',
'sk':'Google môže pred vašou voľbou vykonávať obmedzené meranie bez cookies. Voliteľné cookies zostávajú vypnuté do udelenia súhlasu.',
'es':'Google puede realizar mediciones limitadas sin cookies antes de tu elección. Las cookies opcionales permanecen desactivadas sin tu consentimiento.',
'it':'Google può effettuare misurazioni limitate senza cookie prima della tua scelta. I cookie facoltativi restano disattivati senza consenso.',
'pt':'A Google pode efetuar medições limitadas sem cookies antes da sua escolha. Os cookies opcionais permanecem desativados sem consentimento.',
'nl':'Google kan vóór uw keuze beperkte metingen zonder cookies uitvoeren. Optionele cookies blijven uit totdat u toestemming geeft.',
'lb':'Google ka virun Ärer Auswiel ageschränkt ouni Cookie moossen. Optional Cookie bleiwen ouni Är Zoustëmmung ausgeschalt.',
'da':'Google kan foretage begrænset måling uden cookies før dit valg. Valgfrie cookies forbliver slået fra indtil dit samtykke.',
'sv':'Google kan utföra begränsad mätning utan cookies före ditt val. Valfria cookies förblir avstängda tills du samtycker.',
'nb':'Google kan utføre begrenset måling uten informasjonskapsler før du velger. Valgfrie informasjonskapsler er avslått til du samtykker.',
'fi':'Google voi tehdä rajoitettua mittausta ilman evästeitä ennen valintaasi. Valinnaiset evästeet pysyvät pois käytöstä suostumukseesi asti.',
'uk':'Google може виконувати обмежене вимірювання без cookie до вашого вибору. Необов’язкові cookie вимкнені до надання згоди.',
'bg':'Google може да извършва ограничено измерване без бисквитки преди вашия избор. Незадължителните бисквитки остават изключени до съгласие.',
'hr':'Google može provoditi ograničeno mjerenje bez kolačića prije vašeg odabira. Neobavezni kolačići ostaju isključeni do privole.',
'et':'Google võib enne teie valikut teha piiratud mõõtmist ilma küpsisteta. Valikulised küpsised on kuni nõusolekuni välja lülitatud.',
'el':'Η Google μπορεί να εκτελεί περιορισμένη μέτρηση χωρίς cookies πριν επιλέξετε. Τα προαιρετικά cookies παραμένουν ανενεργά μέχρι τη συγκατάθεσή σας.',
'hu':'A Google korlátozott mérést végezhet sütik nélkül a választás előtt. Az opcionális sütik a hozzájárulásig kikapcsolva maradnak.',
'ga':'Féadfaidh Google tomhas teoranta gan fianáin a dhéanamh sula roghnaíonn tú. Fanann fianáin roghnacha as go dtí go dtoilíonn tú.',
'lv':'Google var veikt ierobežotus mērījumus bez sīkdatnēm pirms jūsu izvēles. Neobligātās sīkdatnes paliek izslēgtas līdz piekrišanai.',
'lt':'Google gali atlikti ribotą matavimą be slapukų prieš jūsų pasirinkimą. Nebūtini slapukai lieka išjungti iki sutikimo.',
'mt':'Google tista’ tagħmel kejl limitat mingħajr cookies qabel l-għażla tiegħek. Il-cookies mhux obbligatorji jibqgħu mitfija sakemm tagħti l-kunsens.',
'ro':'Google poate efectua măsurători limitate fără cookie-uri înainte de alegerea ta. Cookie-urile opționale rămân oprite până la consimțământ.',
'sl':'Google lahko pred vašo izbiro izvaja omejeno merjenje brez piškotkov. Neobvezni piškotki ostanejo izklopljeni do privolitve.'}
for locale,notice in notices.items():
 p=root/'translations'/f'{locale}.json';data=json.loads(p.read_text());data['advanced_notice']=notice
 p.write_text(json.dumps(data,ensure_ascii=False,indent=2)+'\n')
