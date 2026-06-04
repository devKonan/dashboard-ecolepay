-- Migration PostgreSQL : Tarifs personnalisés par élève et tranches de paiement

CREATE TABLE IF NOT EXISTS tb_eleve_tarifs (
  id SERIAL PRIMARY KEY,
  id_eleve INTEGER NOT NULL,
  id_ecole INTEGER NOT NULL,
  type VARCHAR(50) NOT NULL,
  montant_total INTEGER NOT NULL,
  annee_scolaire VARCHAR(20) NOT NULL,
  date_add TIMESTAMP NOT NULL,
  UNIQUE (id_eleve, id_ecole, type, annee_scolaire)
);

CREATE INDEX idx_eleve_tarifs_eleve ON tb_eleve_tarifs (id_eleve);
CREATE INDEX idx_eleve_tarifs_ecole_annee ON tb_eleve_tarifs (id_ecole, annee_scolaire);

CREATE TABLE IF NOT EXISTS tb_eleve_tranches (
  id SERIAL PRIMARY KEY,
  id_eleve_tarif INTEGER NOT NULL REFERENCES tb_eleve_tarifs(id) ON DELETE CASCADE,
  numero_tranche INTEGER NOT NULL,
  montant INTEGER NOT NULL,
  date_echeance DATE NOT NULL,
  statut VARCHAR(20) NOT NULL DEFAULT 'en_attente',
  id_paiement INTEGER DEFAULT NULL
);

CREATE INDEX idx_eleve_tranches_tarif ON tb_eleve_tranches (id_eleve_tarif);
CREATE INDEX idx_eleve_tranches_statut ON tb_eleve_tranches (statut);
CREATE INDEX idx_eleve_tranches_echeance ON tb_eleve_tranches (date_echeance);
