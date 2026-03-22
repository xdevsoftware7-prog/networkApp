<x-master title='Email Verification'>
    <div
        style="margin: 0; padding: 0; background-color: #f0ece4; font-family: Georgia, 'Times New Roman', serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 48px 16px;">
        <!-- Carte -->
        <div
            style="max-width: 560px; width: 100%; background-color: #faf8f4; border: 1px solid #d9d2c5; border-radius: 2px; overflow: hidden; animation: fadeUp 0.7s ease both;">

            <!-- En-tête -->
            <div
                style="background-color: #1a1410; padding: 40px 48px 36px; text-align: center; border-bottom: 3px solid #c8a96e;">
                <p
                    style="margin: 0 0 6px 0; font-size: 11px; letter-spacing: 4px; color: #c8a96e; text-transform: uppercase; font-family: Georgia, serif;">
                    Maison</p>
                <h1
                    style="margin: 0; font-size: 32px; font-weight: 400; color: #faf8f4; letter-spacing: 2px; font-family: Georgia, serif;">
                    LUMIÈRE</h1>
                <p
                    style="margin: 8px 0 0 0; font-size: 11px; letter-spacing: 2px; color: #8a7a6a; text-transform: uppercase; font-family: Georgia, serif;">
                    Épicerie Fine &amp; Art de Vivre</p>
            </div>

            <!-- Corps -->
            <div style="padding: 52px 48px 40px; text-align: center;">

                <!-- Icône check animée -->
                <div
                    style="position: relative; display: inline-flex; align-items: center; justify-content: center; width: 80px; height: 80px; margin-bottom: 36px; animation: scaleIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) 0.3s both;">
                    <!-- Anneau pulsant -->
                    <div
                        style="position: absolute; inset: 0; border-radius: 50%; border: 2px solid #c8a96e; animation: ringPulse 1.4s ease-out 0.8s both;">
                    </div>
                    <!-- Cercle -->
                    <div
                        style="width: 80px; height: 80px; border-radius: 50%; background-color: #1a1410; border: 2px solid #c8a96e; display: flex; align-items: center; justify-content: center;">
                        <svg viewBox="0 0 34 34" xmlns="http://www.w3.org/2000/svg" style="width: 34px; height: 34px;">
                            <polyline points="6,18 13,25 28,10"
                                style="stroke: #c8a96e; stroke-width: 3; stroke-linecap: round; stroke-linejoin: round; fill: none; stroke-dasharray: 80; stroke-dashoffset: 80; animation: drawCheck 0.5s ease forwards 0.6s;" />
                        </svg>
                    </div>
                </div>

                <!-- Label -->
                <p
                    style="margin: 0 0 10px 0; font-size: 11px; letter-spacing: 3px; color: #c8a96e; text-transform: uppercase; font-family: Georgia, serif; animation: fadeUp 0.6s ease 0.5s both;">
                    Compte activé</p>

                <!-- Titre -->
                <h2
                    style="margin: 0 0 20px 0; font-size: 26px; font-weight: 400; color: #1a1410; letter-spacing: 1px; font-family: Georgia, serif; animation: fadeUp 0.6s ease 0.6s both;">
                    Votre adresse e-mail est confirmée</h2>

                <!-- Texte -->
                <p
                    style="margin: 0 auto 36px; font-size: 15px; line-height: 1.8; color: #3a2e24; max-width: 400px; font-family: Georgia, serif; animation: fadeUp 0.6s ease 0.7s both;">
                    Chère Isabelle, votre compte Maison Lumière est désormais pleinement actif.
                    Vous pouvez accéder à l'ensemble de nos services et commencer à explorer notre sélection.
                </p>

                <!-- Séparateur décoratif -->
                <div
                    style="display: flex; align-items: center; justify-content: center; gap: 12px; margin: 0 auto 36px; animation: fadeUp 0.6s ease 0.75s both;">
                    <div style="width: 80px; height: 1px; background-color: #d9d2c5;"></div>
                    <span style="color: #c8a96e; font-size: 12px;">◆</span>
                    <div style="width: 80px; height: 1px; background-color: #d9d2c5;"></div>
                </div>

                <!-- Bouton CTA -->
                <div style="animation: fadeUp 0.6s ease 0.85s both;">
                    <a href="http://127.0.0.1:8000/login"
                        style="display: inline-block; background-color: #1a1410; color: #c8a96e; text-decoration: none; padding: 18px 48px; font-size: 11px; letter-spacing: 3px; text-transform: uppercase; font-family: Georgia, serif; border: 1px solid #c8a96e;">
                        Accéder à mon compte
                    </a>
                </div>

            </div>

            <!-- Séparateur -->
            <div style="height: 1px; background-color: #d9d2c5; margin: 0 48px;"></div>

            <!-- Footer -->
            <div style="padding: 28px 48px 36px; text-align: center; animation: fadeUp 0.6s ease 0.95s both;">
                <p
                    style="margin: 0 0 6px 0; font-size: 11px; color: #8a7a6a; line-height: 1.8; font-family: Georgia, serif;">
                    Des questions ? Contactez-nous à
                    <a href="mailto:service@maisonlumiere.fr"
                        style="color: #c8a96e; text-decoration: none;">service@maisonlumiere.fr</a>
                </p>
                <p
                    style="margin: 0; font-size: 10px; letter-spacing: 2px; color: #b0a898; text-transform: uppercase; font-family: Georgia, serif;">
                    Maison Lumière · 8 Passage de la Bonne Graine, Paris
                </p>
                <p style="margin: 8px 0 0 0; font-size: 10px; color: #b0a898; font-family: Georgia, serif;">
                    <a href="#" style="color: #b0a898; text-decoration: none;">Politique de confidentialité</a>
                </p>
            </div>

        </div>
    </div>
</x-master>
