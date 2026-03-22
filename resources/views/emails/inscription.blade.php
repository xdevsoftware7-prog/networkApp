<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Confirmez votre adresse e-mail</title>
</head>

<body style="margin: 0; padding: 0; background-color: #f0ece4; font-family: Georgia, 'Times New Roman', serif;">

    <!-- Préheader caché -->
    <span style="display: none; max-height: 0; overflow: hidden; mso-hide: all;">
        Bienvenue {{ $name }} — confirmez votre adresse pour activer votre compte.
    </span>

    <!-- Wrapper principal -->
    <table width="100%" cellpadding="0" cellspacing="0" border="0"
        style="background-color: #f0ece4; padding: 48px 16px;">
        <tr>
            <td align="center">

                <!-- Carte email -->
                <table width="600" cellpadding="0" cellspacing="0" border="0"
                    style="max-width: 600px; width: 100%; background-color: #faf8f4; border: 1px solid #d9d2c5; border-radius: 2px;">

                    <!-- En-tête -->
                    <tr>
                        <td
                            style="background-color: #1a1410; padding: 40px 48px 36px; text-align: center; border-bottom: 3px solid #c8a96e;">
                            <p
                                style="margin: 0 0 6px 0; font-size: 11px; letter-spacing: 4px; color: #c8a96e; text-transform: uppercase; font-family: Georgia, serif;">
                                Maison</p>
                            <h1
                                style="margin: 0; font-size: 32px; font-weight: 400; color: #faf8f4; letter-spacing: 2px; font-family: Georgia, serif;">
                                LUMIÈRE</h1>
                            <p
                                style="margin: 8px 0 0 0; font-size: 11px; letter-spacing: 2px; color: #8a7a6a; text-transform: uppercase; font-family: Georgia, serif;">
                                Épicerie Fine & Art de Vivre</p>
                        </td>
                    </tr>

                    <!-- Corps principal -->
                    <tr>
                        <td style="padding: 48px 48px 0;">

                            <!-- Titre section -->
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="border-left: 3px solid #c8a96e; padding-left: 16px;">
                                        <p
                                            style="margin: 0 0 4px 0; font-size: 11px; letter-spacing: 3px; color: #c8a96e; text-transform: uppercase; font-family: Georgia, serif;">
                                            Création de compte</p>
                                        <h2
                                            style="margin: 0; font-size: 24px; font-weight: 400; color: #1a1410; letter-spacing: 1px; font-family: Georgia, serif;">
                                            Confirmez votre adresse e-mail:{{ $email }}</h2>
                                    </td>
                                </tr>
                            </table>

                            <!-- Message de bienvenue -->
                            <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="margin-top: 32px;">
                                <tr>
                                    <td>
                                        <p
                                            style="margin: 0 0 16px 0; font-size: 15px; line-height: 1.8; color: #3a2e24; font-family: Georgia, serif;">
                                            Chère Isabelle,
                                        </p>
                                        <p
                                            style="margin: 0 0 16px 0; font-size: 15px; line-height: 1.8; color: #3a2e24; font-family: Georgia, serif;">
                                            Bienvenue au sein de la Maison Lumière. Votre compte a été créé avec succès.
                                            Il ne vous reste plus qu'une étape : confirmer votre adresse e-mail pour
                                            l'activer.
                                        </p>
                                        <p
                                            style="margin: 0; font-size: 15px; line-height: 1.8; color: #3a2e24; font-family: Georgia, serif;">
                                            Cliquez sur le bouton ci-dessous pour vérifier votre compte. Ce lien est
                                            valable pendant <strong style="color: #1a1410;">24 heures</strong>.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>

                    <!-- Bouton CTA vérification -->
                    <tr>
                        <td style="padding: 40px 48px;" align="center">
                            <a href="{{ $href }}"
                                style="display: inline-block; background-color: #1a1410; color: #c8a96e; text-decoration: none; padding: 18px 48px; font-size: 11px; letter-spacing: 3px; text-transform: uppercase; font-family: Georgia, serif; border: 1px solid #c8a96e;">
                                Vérifier mon compte
                            </a>
                        </td>
                    </tr>

                    <!-- Lien de secours -->
                    <tr>
                        <td style="padding: 0 48px 36px;" align="center">
                            <p style="margin: 0 0 8px 0; font-size: 12px; color: #8a7a6a; font-family: Georgia, serif;">
                                Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur :
                            </p>
                            <p
                                style="margin: 0; font-size: 11px; color: #b0a898; font-family: 'Courier New', monospace; word-break: break-all;">
                                https://maisonlumiere.fr/verify?token=abc123xyz&ref=email
                            </p>
                        </td>
                    </tr>

                    <!-- Séparateur -->
                    <tr>
                        <td style="padding: 0 48px;">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="height: 1px; background-color: #d9d2c5;"></td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Note de sécurité -->
                    <tr>
                        <td style="padding: 24px 48px;">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="background-color: #f5f0e8; border: 1px solid #d9d2c5; padding: 16px 20px;">
                                <tr>
                                    <td>
                                        <p
                                            style="margin: 0; font-size: 12px; color: #8a7a6a; line-height: 1.7; font-family: Georgia, serif; font-style: italic;">
                                            Si vous n'êtes pas à l'origine de cette inscription, ignorez cet e-mail.
                                            Votre adresse ne sera pas enregistrée.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Séparateur -->
                    <tr>
                        <td style="padding: 0 48px;">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="height: 1px; background-color: #d9d2c5;"></td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding: 28px 48px 36px;" align="center">
                            <p
                                style="margin: 0 0 8px 0; font-size: 11px; color: #8a7a6a; font-family: Georgia, serif; line-height: 1.8;">
                                Des questions ? Contactez-nous à
                                <a href="mailto:service@maisonlumiere.fr"
                                    style="color: #c8a96e; text-decoration: none;">service@maisonlumiere.fr</a>
                            </p>
                            <p
                                style="margin: 0; font-size: 10px; letter-spacing: 2px; color: #b0a898; text-transform: uppercase; font-family: Georgia, serif;">
                                Maison Lumière · 8 Passage de la Bonne Graine, Paris
                            </p>
                            <p style="margin: 8px 0 0 0; font-size: 10px; color: #b0a898; font-family: Georgia, serif;">
                                <a href="#" style="color: #b0a898; text-decoration: none;">Politique de
                                    confidentialité</a>
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
