<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        font-family: 'Times New Roman', Times, serif;
        font-size: 11pt;
        color: #1a1a1a;
        background: white;
    }

    .outer-table { width: 100%; height: 277mm; border-collapse: collapse; }
    .main-col { padding: 15mm 15mm 5mm 20mm; vertical-align: top; }
    .side-col { width: 28px; background: #C87137; vertical-align: top; text-align: center; padding-top: 10px; }
    .side-num { color: white; font-size: 12pt; font-weight: bold; margin-bottom: 15px; }
    .side-text { color: white; font-size: 8pt; font-weight: bold; writing-mode: vertical-rl; transform: rotate(180deg); letter-spacing: 2px; }

    /* Header */
    .header-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
    .logo-cell { width: 100px; vertical-align: middle; }
    .text-cell { vertical-align: middle; padding-left: 15px; }
    .text-cell p { font-size: 10pt; font-weight: bold; line-height: 1.7; }

    /* Titres */
    .annexe-num { text-align: center; font-size: 16pt; font-weight: normal; margin-bottom: 8px; }
    .main-title { color: #C87137; font-size: 14pt; font-weight: bold; text-decoration: underline; margin-bottom: 5px; }
    .title-separator { border: none; border-top: 1px dashed #C87137; margin: 5px 0 15px 0; }

    /* Champs */
    .field { margin-bottom: 10px; }
    .field-label { font-weight: bold; color: #C87137; font-size: 11pt; }
    .field-value { font-size: 11pt; }

    .field-row-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }

    /* Tableau jury */
    .jury-table { width: 100%; border-collapse: collapse; margin-top: 8px; font-size: 9pt; }
    .jury-table th { 
        border: 1px solid #1a1a1a; 
        padding: 5px 4px; 
        text-align: center; 
        font-weight: bold;
        font-size: 9pt;
    }
    .jury-table td { 
        border: 1px solid #1a1a1a; 
        padding: 6px 4px; 
        font-size: 9pt;
        min-height: 22px;
    }
    .qualite-cell { color: #C87137; font-weight: bold; }

    /* Signatures */
    .sig-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    .sig-cell { vertical-align: top; font-size: 10pt; }

    /* Footer */
    .footer { border-top: 1.5px solid #1a1a1a; padding: 5px 0; text-align: center; font-size: 8pt; color: #333; margin-top: 8px; }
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

        <!-- Titres -->
        <div class="annexe-num">Annexe 3</div>
        <div class="main-title">Proposition des membres du jury de soutenance de thèse</div>
        <hr class="title-separator">

        <!-- Champs -->
        <div class="field">
            <span class="field-label">Thèse présentée par : </span>
            <span class="field-value">{{ $doctorant ? $doctorant->prenom_util . ' ' . $doctorant->nom_util : '' }}</span>
        </div>

        <table class="field-row-table">
            <tr>
                <td style="width:50%;padding-right:15px">
                    <span class="field-label">Date souhaitée pour la soutenance : </span>
                    <span class="field-value">{{ $these->date_sou_ths ? $these->date_sou_ths->format('d/m/Y') : '' }}</span>
                </td>
                <td style="width:50%;padding-left:15px">
                    <span class="field-label">Spécialité : </span>
                    <span class="field-value">{{ $these->structureRecherche?->libelle_sr ?? '' }}</span>
                </td>
            </tr>
        </table>

        <div class="field">
            <span class="field-label">Titre de la thèse : </span>
            <span class="field-value">{{ $these->sjt_ths }}</span>
        </div>

        <table class="field-row-table">
            <tr>
                <td style="width:50%;padding-right:15px">
                    <span class="field-label">Formation doctorale : </span>
                    <span class="field-value">{{ $these->formation?->intitule_form ?? '' }}</span>
                </td>
                <td style="width:50%;padding-left:15px">
                    <span class="field-label">Date de la première inscription : </span>
                    <span class="field-value">{{ $these->created_at?->format('d/m/Y') ?? '' }}</span>
                </td>
            </tr>
        </table>

        <table class="field-row-table">
            <tr>
                <td style="width:50%;padding-right:15px">
                    <span class="field-label">Le Directeur de thèse : </span>
                    <span class="field-value">
                        {{ $these->directeur ? $these->directeur->civilite_per . ' ' . $these->directeur->lib_nom_per . ' ' . $these->directeur->lib_pren_per : '' }}
                    </span>
                </td>
                <td style="width:50%;padding-left:15px">
                    <span class="field-label">Laboratoire : </span>
                    <span class="field-value">{{ $these->structureRecherche?->libelle_sr ?? '' }}</span>
                </td>
            </tr>
        </table>

        <!-- Tableau membres du jury -->
        <div class="field" style="margin-bottom:5px">
            <span class="field-label">Membres du jury :</span>
        </div>

        <table class="jury-table">
            <thead>
                <tr>
                    <th style="width:25%">Nom et Prénom</th>
                    <th style="width:15%">Grade</th>
                    <th style="width:12%">Qualité</th>
                    <th style="width:20%">Téléphone et E-mail</th>
                    <th style="width:28%">Adresse de l'établissement</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $qualites = ['Président', 'Rapporteur', 'Rapporteur', 'Rapporteur', 'Examinateur', 'Co-directeur', 'Directeur'];
                    $jurys = $these->jurys;
                @endphp
                @foreach($qualites as $i => $qualite)
                    @php $jury = $jurys->get($i); @endphp
                    <tr>
                        <td>{{ $jury?->personnel?->lib_nom_per }} {{ $jury?->personnel?->lib_pren_per }}</td>
                        <td>{{ $jury?->grade_au_moment ?? '' }}</td>
                        <td class="qualite-cell">{{ $qualite }}</td>
                        <td>{{ $jury?->personnel?->mail_per ?? '' }}</td>
                        <td>{{ $jury?->personnel?->organisme?->intitule_org ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Signatures -->
        <div style="text-align:right;margin-top:12px;font-size:10pt">
            Fait à &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; le &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        </div>

        <table class="sig-table" style="margin-top:10px">
            <tr>
                <td class="sig-cell" style="width:50%">
                    <div style="font-weight:bold;font-size:10pt">Avis et signature du Directeur de thèse</div>
                    <div style="font-size:9pt;color:#475569;margin-top:3px">
                        {{ $these->directeur ? $these->directeur->civilite_per . ' ' . $these->directeur->lib_nom_per . ' ' . $these->directeur->lib_pren_per : '' }}
                    </div>
                </td>
                <td class="sig-cell" style="width:50%;text-align:right">
                    <div style="font-weight:bold;font-size:10pt">Avis et signature du Directeur du CEDoc</div>
                </td>
            </tr>
        </table>

        <div style="text-align:center;margin-top:15px;font-weight:bold;font-size:10pt">
            Visa du Chef de l'établissement :
        </div>

        <!-- Footer -->
        <div class="footer">
            <div style="margin-bottom:2px">B.P 146 - Mohammedia</div>
            <div style="margin-bottom:2px">Tél. 0614000400 | Fax: 0520420959 | Courriel : univh2c@univh2c.ma</div>
            <div style="color:#0000EE;text-decoration:underline">http://www.univh2c.ma</div>
        </div>

    </td>

    <!-- Bande latérale orange -->
    <td class="side-col">
        <div class="side-num">3</div>
        <div class="side-text">Recherche scientifique &nbsp;&nbsp;&nbsp; Collège Doctoral</div>
    </td>
</tr>
</table>

</body>
</html>