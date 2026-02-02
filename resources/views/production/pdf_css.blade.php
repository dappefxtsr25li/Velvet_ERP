<style>
    /* 1. Reset & Global */
    @page { margin: 0cm; }
    body {
        font-family: 'Helvetica', sans-serif;
        margin-top: 3cm;
        margin-left: 2cm;
        margin-right: 2cm;
        margin-bottom: 2cm;
        background-color: #ffffff;
        font-size: 13px;
        color: #333;
    }

    /* 2. Header (Fixed) */
    header {
        position: fixed;
        top: 0cm;
        left: 0cm;
        right: 0cm;
        height: 3cm;
        text-align: center;
        line-height: 1.5;
    }
    .brand {
        font-size: 26px;
        font-weight: bold;
        color: #b91c1c;
        text-transform: uppercase;
        padding-top: 25px;
    }
    .sub-brand {
        font-size: 12px;
        color: #555;
        margin-bottom: 10px;
        border-bottom: 3px solid #b91c1c;
        width: 85%;
        margin: 0 auto;
        padding-bottom: 10px;
    }

    /* 3. Typography */
    h2.doc-title {
        text-align: center;
        font-size: 18px;
        text-decoration: underline;
        margin-bottom: 25px;
        margin-top: 0;
        text-transform: uppercase;
    }
    h3 { font-size: 14px; margin-bottom: 5px; margin-top: 15px; }
    p.instruction {
        font-size: 13px;
        text-align: justify;
        line-height: 1.4;
        margin-bottom: 10px;
    }

    /* 4. Tables */
    table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }

    /* Meta Table (Info Batch) */
    .meta-table td { padding: 4px 0; vertical-align: top; }
    .label { width: 140px; font-weight: bold; }

    /* Content Table (Bahan) */
    .content-table th, .content-table td {
        border: 1px solid #333;
        padding: 8px;
    }
    .content-table th {
        background-color: #f0f0f0;
        text-align: center;
        font-weight: bold;
        font-size: 12px;
    }
    .content-table td { font-size: 12px; }
    .center { text-align: center; }
    .bold { font-weight: bold; }

    /* 5. Footer & Signature (DIPERBAIKI) */
    .footer {
        margin-top: 40px;
        width: 100%;
        page-break-inside: avoid;
    }
    /* Tabel Tanda Tangan Khusus */
    .signature-table {
        width: 100%;
        border: none;
    }
    .signature-table td {
        width: 50%;           /* Bagi dua rata kiri kanan */
        text-align: center;   /* Teks di tengah sel */
        vertical-align: top;
        border: none;         /* Hilangkan garis */
        padding: 0;
    }

    .signature-line {
        margin-top: 70px;     /* Jarak untuk tanda tangan */
        border-top: 1px solid #000;
        font-weight: bold;
        width: 70%;           /* Panjang garis tanda tangan */
        margin-left: auto;
        margin-right: auto;
        padding-top: 5px;
    }
</style>
