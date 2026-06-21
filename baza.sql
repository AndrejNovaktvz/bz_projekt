CREATE DATABASE IF NOT EXISTS bz CHARACTER SET utf8mb4 COLLATE utf8mb4_croatian_ci;
USE bz;

DROP TABLE IF EXISTS vijesti;
DROP TABLE IF EXISTS korisnik;

CREATE TABLE vijesti (
  id INT NOT NULL AUTO_INCREMENT,
  datum VARCHAR(50) NOT NULL,
  naslov VARCHAR(255) NOT NULL,
  sazetak TEXT NOT NULL,
  tekst TEXT NOT NULL,
  slika VARCHAR(255) NOT NULL,
  kategorija VARCHAR(100) NOT NULL,
  arhiva TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_croatian_ci;

CREATE TABLE korisnik (
  id INT NOT NULL AUTO_INCREMENT,
  ime VARCHAR(50) NOT NULL,
  prezime VARCHAR(50) NOT NULL,
  korisnicko_ime VARCHAR(50) NOT NULL UNIQUE,
  lozinka VARCHAR(255) NOT NULL,
  razina TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_croatian_ci;

INSERT INTO korisnik (ime, prezime, korisnicko_ime, lozinka, razina) VALUES
('Admin', 'Korisnik', 'admin', '$2y$12$Kwwv3H4e8BUbT5lo59GERObBlXjQskN8xwqHA.b05He21ti1/ETZa', 1);

INSERT INTO vijesti (datum, naslov, sazetak, tekst, slika, kategorija, arhiva) VALUES
('21.06.2026.', 'Klinsmann Junior (22) verlässt Hertha – aber wohin geht er?', 'Abschied aus Berlin', 'Jonathan Klinsmann napušta Berlin nakon završetka sezone. Mladi vratar želi pronaći klub u kojem će imati veću minutažu i priliku za daljnji razvoj. Hertha mu želi sreću u nastavku karijere, a navijači se opraštaju od igrača koji je uvijek pokazivao profesionalan odnos prema klubu.', 'sport1.jpg', 'sport', 0),
('21.06.2026.', 'Paderborn-Coach Baumgart verrät Startelf für Dresden-Spiel', 'Vorm Saisonfinale', 'Das Überraschungs-Team aus Paderborn will sich den Bundesliga-Aufstieg nicht mehr nehmen lassen. Steffen Baumgart, Trainer des Tabellenzweiten, geht selbstbewusst in das Spiel in Dresden. Seine Ostwestfalen gehen das Saison-Finale bei Dynamo Dresden optimistisch an. Wir wollen diesen zweiten Platz verteidigen, sagte Trainer Steffen Baumgart am Freitag und verriet zur Überraschung aller sogar seine Formation. Gegen den Bundesliga-Absteiger hatten die Ostwestfalen zuletzt überzeugend gewonnen. Zum Spiel in Dresden wird Paderborn zum ersten Mal in dieser Saison fliegen. Es kann nächste Woche ja weitergehen, sagte Baumgart. Der Tabellendritte spielt in der Relegation gegen den VfB Stuttgart.', 'baumgart.jpg', 'sport', 0),
('21.06.2026.', 'Alba-Coach: Deutsche dürfen Platz nicht wegen Passes bekommen', 'Vor Playoffs gegen Ulm', 'Alba Berlin priprema se za važne utakmice doigravanja. Trener naglašava da mjesto u momčadi mora biti zasluženo radom, formom i kvalitetom, a ne samo putovnicom. Momčad želi zadržati visoku razinu igre i nastaviti pobjednički niz.', 'sport3.jpg', 'sport', 0),
('21.06.2026.', 'In Sachen Mode hat bei Sandra Maischberger ihr Mann die Hosen an!', 'Sie hasst es, shoppen zu gehen', 'Poznata TV voditeljica Sandra Maischberger otkrila je zanimljive detalje iz privatnog života. Iako je često pred kamerama, priznaje da ne voli kupovinu i da se u modnim izborima često oslanja na supruga. Publika je ovu iskrenost dočekala s puno simpatija.', 'kultura1.jpg', 'kultura', 0),
('21.06.2026.', 'ARD verschiebt Film über Harald Juhnke', 'Fans schauen in die Röhre', 'Dugo najavljivani film o Haraldu Juhnkeu neće biti prikazan u prvotno planiranom terminu. ARD je objavio da se emitiranje odgađa zbog promjena u programu. Obožavatelji će morati pričekati novi datum prikazivanja.', 'kultura2.jpg', 'kultura', 0),
('21.06.2026.', '„Meine Töchter sollen wie ich unabhängig durchs Leben gehen!“', 'TV-Star Mariella Ahrens', 'Mariella Ahrens govorila je o odgoju svojih kćeri i važnosti samostalnosti. Istaknula je da želi da njezine kćeri budu hrabre, neovisne i spremne same donositi odluke. Njezina poruka naišla je na pozitivne reakcije publike.', 'kultura3.jpg', 'kultura', 0);
