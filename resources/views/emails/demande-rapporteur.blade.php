<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; color: #333; margin: 0; padding: 0; }
        .header { background-color: #001429; color: white; padding: 20px 30px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 4px 0 0; font-size: 12px; opacity: 0.7; }
        .content { padding: 30px; }
        .info-box { background: #f8fafc; border-left: 4px solid #001429; padding: 16px; margin: 20px 0; border-radius: 4px; }
        .info-box p { margin: 6px 0; font-size: 14px; }
        .info-box strong { color: #001429; }
        .footer { background: #f1f5f9; padding: 16px 30px; font-size: 12px; color: #94a3b8; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>E-Soutenance — FSTM</h1>
        <p>Université Hassan II de Casablanca</p>
    </div>

    <div class="content">
        <p>Madame / Monsieur <strong>{{ $rapporteur->lib_pren_per }} {{ $rapporteur->lib_nom_per }}</strong>,</p>

        <p>Nous vous informons que vous avez été désigné(e) comme <strong>rapporteur</strong> pour la thèse suivante :</p>

        <div class="info-box">
            <p><strong>Sujet :</strong> {{ $these->sjt_ths }}</p>
            <p><strong>Code thèse :</strong> {{ $these->cd_ths }}</p>
            <p><strong>Formation :</strong> {{ $these->formation->intitule_form ?? '—' }}</p>
        </div>

        <p>Nous vous remercions de votre disponibilité et comptons sur votre expertise pour évaluer ce travail.</p>

        <p>Cordialement,<br>
        <strong>Service doctoral — FSTM Mohammedia</strong></p>
    </div>

    <div class="footer">
        Cet email a été envoyé automatiquement par E-Soutenance FSTM. Merci de ne pas y répondre directement.
    </div>
</body>
</html>
