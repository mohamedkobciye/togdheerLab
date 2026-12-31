<?php
require_once __DIR__ . '/../includes/auth.php';
require_setup_access();
// C:\xampp\htdocs\togdheerLab\database\add_form1_physics_experiments.php
require_once __DIR__ . '/../includes/db_connect.php';

try {
    // Get subject_id for Physics
    $stmt = $pdo->prepare("SELECT id FROM subjects WHERE LOWER(name) = 'physics' LIMIT 1");
    $stmt->execute();
    $subject = $stmt->fetch();
    $subject_id = $subject ? $subject['id'] : 1;

    $experiments = [
        [
            'subject_id' => $subject_id,
            'slug' => 'density-irregular-body',
            'title' => 'Form 1 - Exp 1: Density of an Irregular Body',
            'objectives' => "Aim:\nTo determine the density of an irregular solid (e.g., a pebble).",
            'theory' => "Density is defined as mass per unit volume (ρ = m / V). For an irregular solid that is insoluble in water, its volume is accurately determined using the water displacement method in a measuring cylinder. The volume of water displaced equals the volume of the immersed object.",
            'materials' => "* Measuring cylinder\n* Electronic balance\n* Water\n* Irregular solid (pebble)\n* Fine thread",
            'procedure' => "1. Measure the mass (m) of the pebble using a balance.\n2. Pour water into a measuring cylinder and record initial volume (V1).\n3. Tie the pebble with thread and submerge it completely into the water.\n4. Record the new water level reading (V2).\n5. Calculate displaced volume V = V2 - V1.\n6. Calculate density using Density = Mass ÷ Volume.",
            'result' => "Mass = 45.0 g, Initial Volume = 50.0 mL, Final Volume = 68.0 mL, Displaced Volume = 18.0 cm³, Calculated Density = 2.50 g/cm³.",
            'observation' => "* The water level rises when the pebble is submerged.\n* Displaced volume of water equals the exact volume of the irregular solid.",
            'conclusion' => "Density is the ratio of mass to volume and can be determined for irregular objects using the displacement method.",
            'simulation_url' => "/togdheerLab/physics/index.php?topic=density_irregular"
        ],
        [
            'subject_id' => $subject_id,
            'slug' => 'magnetic-force-experiment',
            'title' => 'Form 1 - Exp 2: Demonstrating Magnetic Force',
            'objectives' => "Aim:\nTo show that magnets exert a force on magnetic materials.",
            'theory' => "Magnets exert non-contact magnetic forces on ferromagnetic materials like iron, steel, nickel, and cobalt. The space surrounding a magnet where its magnetic force can be detected is the magnetic field, represented visually by field lines extending from the North pole to the South pole.",
            'materials' => "* Bar magnet\n* Iron filings\n* Iron nails or paper clips\n* Smooth white card/surface",
            'procedure' => "1. Bring a magnet close to iron nails or paper clips and observe the attraction force.\n2. Vary the distance between magnet and iron objects to note magnetic force dependence on distance.\n3. Place a magnet under a card and sprinkle iron filings evenly over the surface.\n4. Tap the card gently to observe iron filings align along magnetic field lines.",
            'result' => "Paper clips are attracted to the magnet poles. Iron filings align along magnetic field lines running between poles.",
            'observation' => "* Iron nails jump toward the magnet when brought within magnetic range.\n* Iron filings form continuous symmetrical loop patterns outlining the magnetic field.",
            'conclusion' => "Magnets exert attractive forces on magnetic materials and produce magnetic fields.",
            'simulation_url' => "/togdheerLab/physics/index.php?topic=magnetic_force"
        ],
        [
            'subject_id' => $subject_id,
            'slug' => 'electrostatic-force-experiment',
            'title' => 'Form 1 - Exp 3: Demonstrating Electrostatic Force',
            'objectives' => "Aim:\nTo demonstrate electrostatic attraction.",
            'theory' => "Friction causes transfer of electrons between insulating objects. Rubbing a plastic ruler with dry hair or cloth charges it electrostatically. A charged object induces opposite charges on nearby light uncharged objects, producing electrostatic attraction that overcomes gravity.",
            'materials' => "* Plastic ruler or pen\n* Dry hair or woolen cloth\n* Small pieces of light paper",
            'procedure' => "1. Tear paper into small pieces and place them on a flat table.\n2. Rub a plastic ruler vigorously with dry hair or cloth to accumulate static charge.\n3. Bring the charged ruler close to the paper pieces without touching them.\n4. Observe the attraction and motion of the paper pieces.",
            'result' => "Static electric charge accumulated on the ruler exerts an attractive electrostatic force, lifting small paper bits.",
            'observation' => "* Paper pieces jump up from the table and attach to the charged plastic ruler.",
            'conclusion' => "A charged object attracts light objects due to electrostatic force.",
            'simulation_url' => "/togdheerLab/physics/index.php?topic=electrostatic_force"
        ],
        [
            'subject_id' => $subject_id,
            'slug' => 'hookes-law-experiment',
            'title' => 'Form 1 - Exp 4: Investigating Hooke\'s Law',
            'objectives' => "Aim:\nTo investigate the relationship between force and extension.",
            'theory' => "Hooke's Law states that the extension (x) of an elastic material is directly proportional to the applied force (F), provided the elastic limit is not exceeded. Formula: F = k × x, where k is the spring constant (stiffness).",
            'materials' => "* Helical spring\n* Retort stand with clamp\n* Slotted masses (hangers)\n* Meter ruler",
            'procedure' => "1. Suspend the spring vertically from the retort stand clamp.\n2. Record the initial unstretched length (L0) using the ruler.\n3. Add masses (load) one at a time and measure the total stretched length (L).\n4. Calculate extension (x = L - L0) for each applied load.\n5. Plot a graph of Force (N) against Extension (m).",
            'result' => "Plotting Force vs Extension produces a straight line passing through the origin. The slope equals the spring constant (k).",
            'observation' => "* The spring extends proportionately as weight is added.\n* When mass is removed within the elastic limit, the spring returns to original length.",
            'conclusion' => "The extension of a spring is directly proportional to the applied force within its elastic limit.",
            'simulation_url' => "/togdheerLab/physics/index.php?topic=hookes_law"
        ],
        [
            'subject_id' => $subject_id,
            'slug' => 'energy-transformation-experiment',
            'title' => 'Form 1 - Exp 5: Energy Transformation',
            'objectives' => "Aim:\nTo investigate energy conversion in an electric motor.",
            'theory' => "Energy cannot be created or destroyed, but only transformed from one form to another (Law of Conservation of Energy). An electric motor converts electrical energy supplied by a DC source into mechanical kinetic energy to do work (lifting a mass load), with a small portion lost as thermal energy due to resistance and friction.",
            'materials' => "* Electric motor\n* DC battery/power supply\n* Axle with spool thread\n* Hanging mass load\n* Connecting wires with switch",
            'procedure' => "1. Connect an electric motor to a DC battery through a knife switch.\n2. Attach a thread spool to the motor axle and tie a hanging mass load.\n3. Close the switch to energize the motor.\n4. Observe the motor rotation and the lifting of the load.\n5. Adjust voltage to note changes in motor speed and mechanical work rate.",
            'result' => "Electrical current drives the rotor shaft, converting electrical energy into mechanical energy that lifts the hanging load.",
            'observation' => "* Closing the circuit causes the motor axle to rotate rapidly, winding thread around the spool and lifting the load vertically.",
            'conclusion' => "Electrical energy is converted into mechanical energy.",
            'simulation_url' => "/togdheerLab/physics/index.php?topic=energy_transformation"
        ],
        [
            'subject_id' => $subject_id,
            'slug' => 'charging-by-friction-experiment',
            'title' => 'Form 1 - Exp 6: Charging by Friction',
            'objectives' => "Aim:\nTo investigate charging and electrostatic force.",
            'theory' => "Triboelectric charging occurs when two different insulating materials are rubbed together. Friction transfers valence electrons from one material to the other. The material losing electrons acquires a net positive charge, while the material gaining electrons acquires an equal net negative charge. The charged rod then attracts light paper scraps via electrostatic induction.",
            'materials' => "* Plastic rod or pen\n* Woolen cloth or dry hair\n* Small pieces of light paper\n* Electroscope indicator",
            'procedure' => "1. Place small pieces of paper on a dry surface.\n2. Rub a plastic rod vigorously with wool or dry hair for 15 seconds.\n3. Immediately bring the charged rod close to the paper pieces.\n4. Observe electron transfer and electrostatic attraction force.",
            'result' => "Friction causes negative charge buildup on the plastic rod, which attracts neutral paper bits through charge separation.",
            'observation' => "* Paper scraps jump toward and cling to the charged plastic rod after rubbing.",
            'conclusion' => "Friction transfers electric charges, producing electrostatic attraction.",
            'simulation_url' => "/togdheerLab/physics/index.php?topic=charging_friction"
        ],
        [
            'subject_id' => $subject_id,
            'slug' => 'current-series-parallel-experiment',
            'title' => 'Form 1 - Exp 7: Measuring Current in Series and Parallel Circuits',
            'objectives' => "Aim:\nTo measure electric current in series and parallel circuits.",
            'theory' => "In a series circuit, components are connected end-to-end along a single path; hence, electric current (I) remains identical at all points (I_total = I1 = I2). In a parallel circuit, components are connected across common branch points; hence, the total current supplied by the cell splits among parallel branches (I_total = I1 + I2).",
            'materials' => "* Dry cells (batteries)\n* DC Ammeter\n* Miniature lamps (bulbs)\n* Connecting wires\n* Toggle switch",
            'procedure' => "1. Construct a series circuit containing a cell, switch, and two lamps in series.\n2. Connect an ammeter at different positions in the series loop and record current values.\n3. Reconnect the lamps in a parallel circuit.\n4. Measure total current from battery and individual branch currents passing through each lamp.\n5. Compare current behaviors in series versus parallel setups.",
            'result' => "In series, current is equal at all ammeter positions. In parallel, the sum of branch currents equals total supply current.",
            'observation' => "* Series circuit: Ammeter reads the same value anywhere in the loop.\n* Parallel circuit: Total main line current equals the sum of currents through individual parallel branches.",
            'conclusion' => "In a series circuit the current is the same throughout, while in a parallel circuit the total current is shared among the branches.",
            'simulation_url' => "/togdheerLab/physics/index.php?topic=current_series_parallel"
        ]
    ];

    $sql = "INSERT INTO experiments 
            (subject_id, slug, title, objectives, theory, materials, `procedure`, result, observation, conclusion, simulation_url)
            VALUES (:subject_id, :slug, :title, :objectives, :theory, :materials, :procedure, :result, :observation, :conclusion, :simulation_url)
            ON DUPLICATE KEY UPDATE 
            title=VALUES(title), objectives=VALUES(objectives), theory=VALUES(theory), 
            materials=VALUES(materials), `procedure`=VALUES(`procedure`), result=VALUES(result), 
            observation=VALUES(observation), conclusion=VALUES(conclusion), simulation_url=VALUES(simulation_url)";

    $stmt = $pdo->prepare($sql);
    foreach ($experiments as $exp) {
        $stmt->execute($exp);
        echo "Successfully synced: " . $exp['title'] . "\n";
    }
    echo "Form 1 Physics Database sync completed successfully!\n";

} catch (Exception $e) {
    echo "Error syncing database: " . $e->getMessage() . "\n";
}
