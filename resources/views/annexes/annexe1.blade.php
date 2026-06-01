<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        font-family: 'Times New Roman', Times, serif;
        font-size: 12pt;
        color: #1a1a1a;
        background: white;
    }

    .outer-table {
        width: 100%;
        height: 277mm;
        border-collapse: collapse;
    }

    .main-col {
        padding: 20mm 15mm 5mm 20mm;
        vertical-align: top;
    }

    .side-col {
        width: 28px;
        background: #C0272D;
        vertical-align: middle;
        text-align: center;
    }

    .side-text {
        color: white;
        font-size: 9pt;
        font-weight: bold;
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        letter-spacing: 2px;
    }

    /* Header */
    .header-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    .logo-cell { width: 100px; vertical-align: middle; }
    .text-cell { vertical-align: middle; padding-left: 15px; }
    .text-cell p { font-size: 10pt; font-weight: bold; line-height: 1.7; }

    /* Titre */
    .main-title {
        text-align: center;
        color: #C0272D;
        font-size: 20pt;
        font-weight: bold;
        line-height: 1.3;
        margin: 20px 0 8px 0;
    }
    .title-separator {
        border: none;
        border-top: 1px dashed #1a1a1a;
        margin: 8px 0 20px 0;
    }

    /* Champs */
    .field { margin-bottom: 18px; }
    .field-label { font-weight: bold; font-size: 11pt; display: block; margin-bottom: 2px; }
    .field-value { font-size: 11pt; display: block; padding: 2px 0; min-height: 20px; }

    .field-row-table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
    .field-half-cell { vertical-align: top; }

    /* Signatures */
    .sig-table { width: 100%; border-collapse: collapse; margin-top: 25px; }
    .sig-cell { vertical-align: top; }

    /* Footer */
    .footer {
        border-top: 1.5px solid #1a1a1a;
        padding: 5px 20px;
        text-align: center;
        font-size: 8pt;
        color: #333;
        margin-top: 10px;
    }
</style>
</head>
<body>

<table class="outer-table">
<tr>
    <td class="main-col">

        <!-- Header -->
        <table class="header-table">
            <tr>
                <td class="logo-cell">
                    <img src="{{ public_path('images/logo_fstm.png') }}" 
                         style="width:110px;height:110px;object-fit:contain;">
                </td>
                <td class="text-cell">
                    <p>Université Hassan II de Casablanca</p>
                    <p>Etablissement : Faculté des Sciences et Techniques - Mohammedia</p>
                    <p>CED : Sciences, Techniques, Ingénierie et Développement Durable</p>
                </td>
            </tr>
        </table>

        <!-- Titre -->
        <div class="main-title">
            Demande d'autorisation de soutenance de thèse
        </div>
        <hr class="title-separator">

        <!-- Champs -->
        <div class="field">
            <span class="field-label">Nom et prénom du candidat :</span>
            <span class="field-value">{{ $doctorant ? $doctorant->prenom_util . ' ' . $doctorant->nom_util : '' }}</span>
        </div>

        <table class="field-row-table">
            <tr>
                <td class="field-half-cell" style="width:50%;padding-right:15px">
                    <span class="field-label">E-mail :</span>
                    <span class="field-value">{{ $doctorant?->email_util ?? '' }}</span>
                </td>
                <td class="field-half-cell" style="width:50%;padding-left:15px">
                    <span class="field-label">Téléphone :</span>
                    <span class="field-value">&nbsp;</span>
                </td>
            </tr>
        </table>

        <div class="field">
            <span class="field-label">Sujet de la thèse :</span>
            <span class="field-value">{{ $these->sjt_ths }}</span>
        </div>

        <div class="field">
            <span class="field-label">Formation doctorale :</span>
            <span class="field-value">{{ $these->formation?->intitule_form ?? '' }}</span>
        </div>

        <div class="field">
            <span class="field-label">Spécialité :</span>
            <span class="field-value">{{ $these->structureRecherche?->libelle_sr ?? '' }}</span>
        </div>

        <div class="field">
            <span class="field-label">Date de la première inscription :</span>
            <span class="field-value">{{ $these->created_at?->format('d/m/Y') ?? '' }}</span>
        </div>

        <div class="field">
            <span class="field-label">Laboratoire :</span>
            <span class="field-value">{{ $these->structureRecherche?->libelle_sr ?? '' }}</span>
        </div>

        <div class="field">
            <span class="field-label">Date souhaitée pour la soutenance :</span>
            <span class="field-value">{{ $these->date_sou_ths ? $these->date_sou_ths->format('d/m/Y') : '' }}</span>
        </div>

        <!-- Signatures -->
        <table class="sig-table">
            <tr>
                <td class="sig-cell" style="width:50%">
                    <div style="font-size:11pt;margin-bottom:5px">Fait à &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; le &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
                    <div style="font-weight:bold;font-size:11pt;margin-top:30px">Signature du candidat</div>
                </td>
                <td class="sig-cell" style="width:50%;text-align:right">
                    <div style="font-size:11pt;margin-bottom:5px">Fait à &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; le &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
                    <div style="font-weight:bold;font-size:11pt;margin-top:30px">Avis et signature du Directeur de thèse</div>
                    <div style="font-size:10pt;color:#475569;margin-top:5px">
                        {{ $these->directeur ? $these->directeur->civilite_per . ' ' . $these->directeur->lib_nom_per . ' ' . $these->directeur->lib_pren_per : '' }}
                    </div>
                </td>
            </tr>
        </table>

        <!-- Footer -->
        <div class="footer">
            <div style="margin-bottom:2px">B.P 146 - Mohammedia</div>
            <div style="margin-bottom:2px">Tél. 0614000400 | Fax: 0520420959 | Courriel : univh2c@univh2c.ma</div>
            <div style="color:#0000EE;text-decoration:underline">http://www.univh2c.ma</div>
        </div>

    </td>

    <!-- Bande latérale -->
    <td class="side-col">
        <div class="side-text">Recherche scientifique &nbsp;&nbsp;&nbsp; Collège Doctoral</div>
    </td>
</tr>
</table>

</body>
</html>