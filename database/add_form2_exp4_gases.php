<?php
require_once __DIR__ . '/../includes/auth.php';
require_setup_access();
require_once __DIR__ . '/../includes/db_connect.php';
try {
    $stmt = $pdo->prepare("INSERT INTO experiments
        (subject_id, slug, title, objectives, theory, materials, `procedure`, result, observation, conclusion, simulation_url)
        VALUES (1, 'diffusion-in-gases-experiment', 'Form 2 - Exp 4: Diffusion in Gases',
        'Aim:\nTo demonstrate diffusion in gases.',
        'Diffusion in gases occurs because gas molecules possess kinetic energy and move randomly at high velocities in all directions. When a gas at higher concentration is placed adjacent to a region of lower concentration, net molecular movement occurs from high to low concentration. Carbon dioxide (CO2) is denser than air but still diffuses upward through air because random molecular motion overcomes gravity. The limewater test confirms CO2 presence: Ca(OH)2 + CO2 → CaCO3 + H2O (milky precipitate).',
        'Two glass gas jars with lids, carbon dioxide gas source, limewater solution (Ca(OH)2), cover slip / glass plate.',
        '1. Fill one gas jar completely with carbon dioxide gas.\n2. Place the CO2 jar upside-down on top of a second jar containing air.\n3. Remove the cover slip between jars to allow free mixing.\n4. Wait several minutes for diffusion to occur.\n5. Test samples from both jars using limewater.',
        'Both jars eventually test positive for CO2, showing limewater turns milky in both.',
        'Limewater in the upper (air) jar turns milky after some time, proving CO2 diffused upward against gravity.',
        'Gases diffuse because their particles move randomly.',
        '/togdheerLab/physics/index.php?topic=diffusion_gases')
        ON DUPLICATE KEY UPDATE
            title=VALUES(title), objectives=VALUES(objectives), theory=VALUES(theory),
            materials=VALUES(materials), `procedure`=VALUES(`procedure`), result=VALUES(result),
            observation=VALUES(observation), conclusion=VALUES(conclusion), simulation_url=VALUES(simulation_url)");
    $stmt->execute();
    echo "DB sync OK: Form 2 - Exp 4: Diffusion in Gases\n";
} catch(Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
