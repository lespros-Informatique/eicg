<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bienvenue - Groupe EICG</title>
</head>

<body style="margin:0;padding:0;background:#f4f6f9;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f9;padding:40px 0;">
<tr>
<td align="center">

<table width="650" cellpadding="0" cellspacing="0"
style="background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 5px 20px rgba(0,0,0,.08);">

<!-- HEADER -->
<tr>
<td align="center" style="background:#18385f;padding:35px 20px;">

<img src="<?= $logo ?>"
alt="Groupe EICG"
style="height:90px;display:block;margin-bottom:20px;">

<h1 style="margin:0;color:#fff;font-size:28px;">
Bienvenue au Groupe EICG
</h1>

<p style="margin-top:10px;color:#d7e4f3;font-size:15px;">
Culture de l'excellence
</p>

</td>
</tr>

<!-- CONTENT -->
<tr>
<td style="padding:45px;">

<h2 style="margin-top:0;color:#18385f;">
Bonjour <?= htmlspecialchars($nom) ?> 👋
</h2>

<p style="font-size:16px;color:#555;line-height:1.8;">
Nous sommes heureux de vous accueillir sur la plateforme officielle du
<strong>Groupe EICG</strong>.
Votre compte a été créé avec succès.
</p>

<table width="100%" cellpadding="12"
style="margin:30px 0;border-collapse:collapse;background:#f8f9fb;border-radius:8px;">

<tr>
<td width="180">
<strong>Matricule</strong>
</td>

<td style="color:#18385f;font-weight:bold;">
<?= ($matricule) ?>
</td>
</tr>

<tr>
<td>
<strong>Email</strong>
</td>

<td>
<?= ($email) ?>
</td>
</tr>
</table>

<p style="font-size:15px;color:#666;line-height:1.8;">
Conservez soigneusement votre matricule. Il vous permettra d'accéder à votre espace étudiant et de suivre vos activités académiques.
</p>

<p style="font-size:15px;color:#666;line-height:1.8;">
Si vous n'êtes pas à l'origine de cette inscription, veuillez contacter immédiatement l'administration.
</p>

</td>
</tr>

<!-- FOOTER -->
<tr>

<td
style="
background:#18385f;
padding:25px;
text-align:center;
color:#dbe8f7;
font-size:13px;
">

<strong>GROUPE EICG</strong><br>

Culture de l'excellence<br><br>

© <?= date('Y') ?> Groupe EICG.<br>

Tous droits réservés.

</td>

</tr>

</table>

</td>
</tr>
</table>

</body>
</html>