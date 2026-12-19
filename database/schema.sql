-- Reference MySQL schema for a future database-backed prototype.
-- The current local prototype uses an in-memory PHP sample array and does not connect to a database.
CREATE TABLE prototype_files (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    file_name VARCHAR(1024) NOT NULL,
    file_type VARCHAR(16) NOT NULL,
    modified_at DATE NOT NULL,
    size_bytes BIGINT UNSIGNED NOT NULL,
    owner_label VARCHAR(120) NOT NULL,
    summary TEXT NOT NULL,
    PRIMARY KEY (id),
    INDEX idx_prototype_files_name (file_name(191)),
    INDEX idx_prototype_files_type (file_type),
    INDEX idx_prototype_files_modified (modified_at)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO prototype_files
    (file_name, file_type, modified_at, size_bytes, owner_label, summary)
VALUES
    ('A-23-356_Imaduddin-Abdul-Hasib_Worksheet8_UXRequirements_Draft.docx', 'DOC', '2026-12-18', 86016, 'Saya', 'Draf awal kebutuhan UX. Data simulasi.'),
    ('A-23-356_Imaduddin-Abdul-Hasib_Worksheet8_UXRequirements_Revisi-01.pdf', 'PDF', '2026-12-18', 1258291, 'Saya', 'Revisi pertama worksheet kebutuhan UX. Data simulasi.'),
    ('A-23-356_Imaduddin-Abdul-Hasib_Worksheet8_UXRequirements_Revisi-02.pdf', 'PDF', '2026-12-19', 1468006, 'Saya', 'Versi revisi kedua worksheet kebutuhan UX. Data simulasi.'),
    ('A-23-356_Imaduddin-Abdul-Hasib_Worksheet8_UXRequirements_Final.pdf', 'PDF', '2026-12-17', 1363148, 'Saya', 'Versi final sebelumnya. Data simulasi.'),
    ('A-23-356_Imaduddin-Abdul-Hasib_Worksheet7_UserJourney_Final.docx', 'DOC', '2026-12-15', 77824, 'Saya', 'User journey Nara. Data simulasi.'),
    ('A-23-356_Imaduddin-Abdul-Hasib_Worksheet6_Persona_Final.pdf', 'PDF', '2026-12-12', 1013760, 'Saya', 'Persona contoh Nara. Data simulasi.'),
    ('A-23-356_Imaduddin-Abdul-Hasib_InteractionDesign_Notes.txt', 'TXT', '2026-12-10', 18432, 'Saya', 'Catatan perancangan. Data simulasi.');
