CREATE DATABASE restoran_rezervasyon;
GO

USE restoran_rezervasyon;
GO

CREATE TABLE rezervasyonlar (
    id INT IDENTITY(1,1) PRIMARY KEY,
    ad NVARCHAR(50) NOT NULL,
    soyad NVARCHAR(50) NOT NULL,
    telefon NVARCHAR(20) NOT NULL,
    email NVARCHAR(120) NULL,
    sube NVARCHAR(80) NOT NULL,
    kisi_sayisi INT NOT NULL,
    tarih DATE NOT NULL,
    saat TIME NOT NULL,
    notlar NVARCHAR(500) NULL,
    olusturma_tarihi DATETIME2 NOT NULL DEFAULT SYSDATETIME()
);

-- Aynı kişi aynı şube/tarih/saat için tekrar kayıt oluşturamasın
CREATE UNIQUE INDEX UX_rezervasyon_kisi_slot
ON rezervasyonlar (telefon, sube, tarih, saat);

-- Şube bazlı slot sorguları hızlansın
CREATE INDEX IX_rezervasyon_sube_slot
ON rezervasyonlar (sube, tarih, saat);
GO
