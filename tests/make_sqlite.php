<?php // Hanya untuk pengujian tanpa MySQL: membuat database SQLite dengan struktur setara database.sql.
$f = $argv[1]; @unlink($f); $p = new PDO('sqlite:' . $f); $p->exec('PRAGMA foreign_keys=ON');
$p->exec("
CREATE TABLE users (user_id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL, email TEXT NOT NULL UNIQUE, password TEXT NOT NULL, phone TEXT NOT NULL, role TEXT NOT NULL DEFAULT 'volunteer', created_at TEXT NOT NULL);
CREATE TABLE activities (activity_id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL, description TEXT NOT NULL, `date` TEXT NOT NULL, `time` TEXT NOT NULL, location TEXT NOT NULL, capacity INTEGER NOT NULL, status TEXT NOT NULL DEFAULT 'upcoming');
CREATE TABLE documentation (documentation_id INTEGER PRIMARY KEY AUTOINCREMENT, activity_id INTEGER NOT NULL REFERENCES activities(activity_id) ON DELETE CASCADE, title TEXT NOT NULL, image TEXT, description TEXT);
CREATE TABLE registrations (registration_id INTEGER PRIMARY KEY AUTOINCREMENT, user_id INTEGER NOT NULL REFERENCES users(user_id) ON DELETE CASCADE, activity_id INTEGER NOT NULL REFERENCES activities(activity_id) ON DELETE CASCADE, registration_date TEXT NOT NULL, status TEXT NOT NULL DEFAULT 'pending', attendance TEXT, UNIQUE(user_id,activity_id));
CREATE TABLE donations (donation_id INTEGER PRIMARY KEY AUTOINCREMENT, user_id INTEGER NOT NULL REFERENCES users(user_id) ON DELETE CASCADE, activity_id INTEGER REFERENCES activities(activity_id) ON DELETE SET NULL, amount INTEGER NOT NULL, payment_method TEXT NOT NULL, proof TEXT NOT NULL, status TEXT NOT NULL DEFAULT 'pending', donation_date TEXT NOT NULL);
CREATE TABLE donation_receipts (receipt_id INTEGER PRIMARY KEY AUTOINCREMENT, donation_id INTEGER NOT NULL UNIQUE REFERENCES donations(donation_id) ON DELETE CASCADE, receipt_number TEXT NOT NULL UNIQUE, issued_date TEXT NOT NULL, receipt_file TEXT NOT NULL);
CREATE TABLE certificates (certificate_id INTEGER PRIMARY KEY AUTOINCREMENT, registration_id INTEGER NOT NULL UNIQUE REFERENCES registrations(registration_id) ON DELETE CASCADE, certificate_number TEXT NOT NULL UNIQUE, issued_date TEXT NOT NULL, certificate_file TEXT NOT NULL);
CREATE TABLE feedback (feedback_id INTEGER PRIMARY KEY AUTOINCREMENT, registration_id INTEGER NOT NULL UNIQUE REFERENCES registrations(registration_id) ON DELETE CASCADE, rating INTEGER NOT NULL, comment TEXT, suggestion TEXT, submitted_at TEXT NOT NULL);
CREATE TABLE report_donations (donation_id INTEGER PRIMARY KEY REFERENCES donations(donation_id) ON DELETE CASCADE, added_at TEXT NOT NULL);
");
$i = $p->prepare('INSERT INTO users (name,email,password,phone,role,created_at) VALUES (?,?,?,?,?,?)');
$i->execute(['Admin BIK','admin@bik.test',password_hash('admin123',PASSWORD_DEFAULT),'081200000001','admin',date('c')]);
$i->execute(['Volunteer Contoh','volunteer@bik.test',password_hash('volunteer123',PASSWORD_DEFAULT),'081200000002','volunteer',date('c')]);
$a = $p->prepare('INSERT INTO activities (name,description,`date`,`time`,location,capacity,status) VALUES (?,?,?,?,?,?,?)');
foreach ([['Bakti Sosial Panti','Deskripsi','2026-12-06','08:00:00','Surabaya',20,'upcoming'],['Kelas Literasi','Deskripsi','2026-12-13','13:00:00','Surabaya',1,'upcoming'],['Donor Darah','Deskripsi','2026-10-18','09:00:00','Surabaya',40,'completed']] as $r) $a->execute($r);
$p->exec("INSERT INTO documentation (activity_id,title,image,description) VALUES (3,'Antrean donor','','Peserta mendaftar')");
echo "ok\n";
