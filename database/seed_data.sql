USE science_lab;

-- Clear existing seed data to prevent duplicate keys or inconsistencies
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE experiments;
TRUNCATE TABLE quiz_questions;
TRUNCATE TABLE formula_library;
SET FOREIGN_KEY_CHECKS = 1;

-- Seed Experiments
INSERT INTO experiments (subject_id, slug, title, objectives, theory, materials, `procedure`, result, observation, conclusion, simulation_url)
VALUES 
-- PHYSICS (Subject 1)
(1, 'pendulum-motion', 'Simple Pendulum Experiment', 
 'To study the relationship between the length of a simple pendulum and its time period.',
 'A simple pendulum consists of a small metallic bob suspended by a light, inextensible string. The time period (T) of a simple pendulum is given by T = 2*pi*sqrt(L/g), where L is the length of the string and g is acceleration due to gravity.',
 'Metallic bob, light string, stand with clamp, stopwatch, meter ruler.',
 '1. Tie the bob to one end of the string.\n2. Clamp the other end securely to the stand.\n3. Measure the length (L) of the string from suspension point to center of the bob.\n4. Displace the bob slightly and let it swing.\n5. Record the time taken for 20 oscillations using a stopwatch.\n6. Divide by 20 to find the time period (T).',
 'The ratio L/T^2 remains constant, verifying the relationship.',
 'As the length of the pendulum increases, the time period of swing increases correspondingly.',
 'The time period of a simple pendulum is directly proportional to the square root of its length, confirming T^2 = (4*pi^2/g) * L.',
 '/togdheerLab/physics/index.php?topic=pendulum'),

(1, 'ohms-law', 'Ohm\'s Law Verification',
 'To verify Ohm\'s Law by studying the relationship between current and potential difference across a resistor.',
 'Ohm\'s law states that the current (I) flowing through a conductor is directly proportional to the potential difference (V) across its ends, provided temperature and other physical conditions remain constant. V = I * R.',
 'Resistor, ammeter, voltmeter, variable DC power supply, connecting wires.',
 '1. Connect the resistor, ammeter, and power supply in series.\n2. Connect the voltmeter in parallel across the resistor.\n3. Turn on power supply and adjust the voltage.\n4. Record the voltmeter (V) and ammeter (I) readings.\n5. Change voltage and take 5 different sets of readings.',
 'Plotting V vs I yields a straight line passing through the origin. The slope equals the resistance (R).',
 'As voltage is increased, the current increases proportionally in a linear manner.',
 'The potential difference across a conductor is directly proportional to the current passing through it, thus verifying V = IR.',
 '/togdheerLab/physics/index.php?topic=electricity'),

(1, 'projectile-motion', 'Projectile Motion Trajectory',
 'To study the path of a projectile launched at different angles and initial velocities.',
 'A projectile is an object thrown into the air, subject only to acceleration due to gravity. The trajectory path is a parabola. Maximum range occurs at a launch angle of 45 degrees, assuming no air resistance.',
 'Ballistic launcher simulator, projectile bob, angle protractor, distance markers.',
 '1. Set the initial launch velocity to 60 m/s.\n2. Adjust the launcher angle to 15, 30, 45, 60, and 75 degrees.\n3. Launch the projectile and track the landing point coordinates.\n4. Record the horizontal range and maximum height reached for each angle.',
 'Maximum horizontal range is achieved at exactly 45 degrees. Larger angles yield higher peak altitudes but shorter horizontal range.',
 'The projectile traces a smooth symmetric parabolic curve before impacting the ground surface.',
 'The horizontal range and peak altitude are strongly dependent on the launch angle, confirming that 45 degrees optimizes range.',
 '/togdheerLab/physics/index.php?topic=projectile'),

-- FORM 1 PHYSICS EXPERIMENTS
(1, 'density-irregular-body', 'Form 1 - Exp 1: Density of an Irregular Body',
 'Aim:\nTo determine the density of an irregular solid (e.g., a pebble).',
 'Density is defined as mass per unit volume (ρ = m / V). For an irregular solid that is insoluble in water, its volume is accurately determined using the water displacement method in a measuring cylinder. The volume of water displaced equals the volume of the immersed object.',
 'Measuring cylinder, electronic balance, water, irregular solid (pebble), fine thread.',
 '1. Measure the mass (m) of the pebble using a balance.\n2. Pour water into a measuring cylinder and record initial volume (V1).\n3. Tie the pebble with thread and submerge it completely into the water.\n4. Record the new water level reading (V2).\n5. Calculate displaced volume V = V2 - V1.\n6. Calculate density using Density = Mass ÷ Volume.',
 'Mass = 45.0 g, Initial Volume = 50.0 mL, Final Volume = 68.0 mL, Displaced Volume = 18.0 cm³, Calculated Density = 2.50 g/cm³.',
 'The water level rises when the pebble is submerged. Displaced volume of water equals the exact volume of the irregular solid.',
 'Density is the ratio of mass to volume and can be determined for irregular objects using the displacement method.',
 '/togdheerLab/physics/index.php?topic=density_irregular'),

(1, 'magnetic-force-experiment', 'Form 1 - Exp 2: Demonstrating Magnetic Force',
 'Aim:\nTo show that magnets exert a force on magnetic materials.',
 'Magnets exert non-contact magnetic forces on ferromagnetic materials like iron, steel, nickel, and cobalt. The space surrounding a magnet where its magnetic force can be detected is the magnetic field, represented visually by field lines extending from the North pole to the South pole.',
 'Bar magnet, iron filings, iron nails or paper clips, smooth white card/surface.',
 '1. Bring a magnet close to iron nails or paper clips and observe the attraction force.\n2. Vary the distance between magnet and iron objects to note magnetic force dependence on distance.\n3. Place a magnet under a card and sprinkle iron filings evenly over the surface.\n4. Tap the card gently to observe iron filings align along magnetic field lines.',
 'Paper clips are attracted to the magnet poles. Iron filings align along magnetic field lines running between poles.',
 'Iron nails jump toward the magnet when brought within magnetic range. Iron filings form continuous symmetrical loop patterns outlining the magnetic field.',
 'Magnets exert attractive forces on magnetic materials and produce magnetic fields.',
 '/togdheerLab/physics/index.php?topic=magnetic_force'),

(1, 'electrostatic-force-experiment', 'Form 1 - Exp 3: Demonstrating Electrostatic Force',
 'Aim:\nTo demonstrate electrostatic attraction.',
 'Friction causes transfer of electrons between insulating objects. Rubbing a plastic ruler with dry hair or cloth charges it electrostatically. A charged object induces opposite charges on nearby light uncharged objects, producing electrostatic attraction that overcomes gravity.',
 'Plastic ruler or pen, dry hair or woolen cloth, small pieces of light paper.',
 '1. Tear paper into small pieces and place them on a flat table.\n2. Rub a plastic ruler vigorously with dry hair or cloth to accumulate static charge.\n3. Bring the charged ruler close to the paper pieces without touching them.\n4. Observe the attraction and motion of the paper pieces.',
 'Static electric charge accumulated on the ruler exerts an attractive electrostatic force, lifting small paper bits.',
 'Paper pieces jump up from the table and attach to the charged plastic ruler.',
 'A charged object attracts light objects due to electrostatic force.',
 '/togdheerLab/physics/index.php?topic=electrostatic_force'),

(1, 'hookes-law-experiment', 'Form 1 - Exp 4: Investigating Hooke\'s Law',
 'Aim:\nTo investigate the relationship between force and extension.',
 'Hooke\'s Law states that the extension (x) of an elastic material is directly proportional to the applied force (F), provided the elastic limit is not exceeded. Formula: F = k × x, where k is the spring constant (stiffness).',
 'Helical spring, retort stand with clamp, slotted masses (hangers), meter ruler.',
 '1. Suspend the spring vertically from the retort stand clamp.\n2. Record the initial unstretched length (L0) using the ruler.\n3. Add masses (load) one at a time and measure the total stretched length (L).\n4. Calculate extension (x = L - L0) for each applied load.\n5. Plot a graph of Force (N) against Extension (m).',
 'Plotting Force vs Extension produces a straight line passing through the origin. The slope equals the spring constant (k).',
 'The spring extends proportionately as weight is added. When mass is removed within the elastic limit, the spring returns to original length.',
 'The extension of a spring is directly proportional to the applied force within its elastic limit.',
 '/togdheerLab/physics/index.php?topic=hookes_law'),

(1, 'energy-transformation-experiment', 'Form 1 - Exp 5: Energy Transformation',
 'Aim:\nTo investigate energy conversion in an electric motor.',
 'Energy cannot be created or destroyed, but only transformed from one form to another (Law of Conservation of Energy). An electric motor converts electrical energy supplied by a DC source into mechanical kinetic energy to do work (lifting a mass load), with a small portion lost as thermal energy due to resistance and friction.',
 'Electric motor, DC battery/power supply, axle with spool thread, hanging mass load, connecting wires with switch.',
 '1. Connect an electric motor to a DC battery through a knife switch.\n2. Attach a thread spool to the motor axle and tie a hanging mass load.\n3. Close the switch to energize the motor.\n4. Observe the motor rotation and the lifting of the load.\n5. Adjust voltage to note changes in motor speed and mechanical work rate.',
 'Electrical current drives the rotor shaft, converting electrical energy into mechanical energy that lifts the hanging load.',
 'Closing the circuit causes the motor axle to rotate rapidly, winding thread around the spool and lifting the load vertically.',
 'Electrical energy is converted into mechanical energy.',
 '/togdheerLab/physics/index.php?topic=energy_transformation'),

(1, 'charging-by-friction-experiment', 'Form 1 - Exp 6: Charging by Friction',
 'Aim:\nTo investigate charging and electrostatic force.',
 'Triboelectric charging occurs when two different insulating materials are rubbed together. Friction transfers valence electrons from one material to the other. The material losing electrons acquires a net positive charge, while the material gaining electrons acquires an equal net negative charge. The charged rod then attracts light paper scraps via electrostatic induction.',
 'Plastic rod or pen, woolen cloth or dry hair, small pieces of light paper, electroscope indicator.',
 '1. Place small pieces of paper on a dry surface.\n2. Rub a plastic rod vigorously with wool or dry hair for 15 seconds.\n3. Immediately bring the charged rod close to the paper pieces.\n4. Observe electron transfer and electrostatic attraction force.',
 'Friction causes negative charge buildup on the plastic rod, which attracts neutral paper bits through charge separation.',
 'Paper scraps jump toward and cling to the charged plastic rod after rubbing.',
 'Friction transfers electric charges, producing electrostatic attraction.',
 '/togdheerLab/physics/index.php?topic=charging_friction'),

(1, 'current-series-parallel-experiment', 'Form 1 - Exp 7: Measuring Current in Series and Parallel Circuits',
 'Aim:\nTo measure electric current in series and parallel circuits.',
 'In a series circuit, components are connected end-to-end along a single path; hence, electric current (I) remains identical at all points (I_total = I1 = I2). In a parallel circuit, components are connected across common branch points; hence, the total current supplied by the cell splits among parallel branches (I_total = I1 + I2).',
 'Dry cells (batteries), DC Ammeter, miniature lamps (bulbs), connecting wires, toggle switch.',
 '1. Construct a series circuit containing a cell, switch, and two lamps in series.\n2. Connect an ammeter at different positions in the series loop and record current values.\n3. Reconnect the lamps in a parallel circuit.\n4. Measure total current from battery and individual branch currents passing through each lamp.\n5. Compare current behaviors in series versus parallel setups.',
 'In series, current is equal at all ammeter positions. In parallel, the sum of branch currents equals total supply current.',
 'Series circuit: Ammeter reads the same value anywhere in the loop. Parallel circuit: Total main line current equals the sum of currents through individual parallel branches.',
 'In a series circuit the current is the same throughout, while in a parallel circuit the total current is shared among the branches.',
 '/togdheerLab/physics/index.php?topic=current_series_parallel'),

-- FORM 2 PHYSICS EXPERIMENTS
(1, 'brownian-motion-experiment', 'Form 2 - Exp 1: Brownian Motion',
 'Aim:\nTo demonstrate Brownian motion in air.',
 'Brownian motion is the continuous, random, haphazard motion of microscopic suspended particles in a fluid (liquid or gas). When smoke particles inside a smoke cell are illuminated under a microscope, bright specks of smoke are observed constantly changing direction. This occurs because tiny invisible air molecules moving at high velocities bombard the larger smoke particles unevenly from all sides.',
 'Smoke cell glass container, compound microscope, intense bright light source / converging lens, drinking straw & smouldering paper, glass cover slip.',
 '1. Fill the smoke cell with a small amount of smoke using a drinking straw.\n2. Seal the cell with a glass cover slip.\n3. Illuminate the smoke cell from the side using a bright concentrated light source.\n4. Focus the microscope onto the illuminated smoke cell.\n5. Observe the motion of the illuminated smoke specks.',
 'Bright specks of smoke execute continuous random zigzag motion against a dark background.',
 'Smoke specks move in unpredictable zigzag trajectories without stopping. Higher temperature increases the speed of random motion.',
 'Smoke particles move randomly because they are continuously hit by air molecules.',
 '/togdheerLab/physics/index.php?topic=brownian_motion'),

(1, 'electromagnetism-experiment', 'Form 2 - Exp 2: Electromagnetism',
 'Aim:\nTo construct and test an electromagnet.',
 'Electromagnetism is the magnetic field produced by an electric current. When an electric current flows through a coil of insulated wire wound around a soft iron core, a temporary magnetic field is created. The magnetic field strength (B) increases with increasing current (voltage) and increasing number of coil turns (N). When current is switched off, magnetism disappears.',
 'Soft iron nail (core), insulated copper wire, DC Battery / Power supply, knife switch, box of iron paper clips.',
 '1. Wind insulated copper wire tightly around a soft iron nail to form a solenoid coil.\n2. Connect the wire ends to a battery through a switch.\n3. Close the switch to pass electric current through the coil.\n4. Bring the nail tip near a pile of paper clips and count how many clips are picked up.\n5. Increase the number of turns (N) and voltage (V) to observe magnetic force changes.\n6. Open the switch to show that paper clips fall off when current stops.',
 'The iron nail becomes magnetized when current flows and attracts paper clips. Increasing coil turns or current increases magnetic strength.',
 'Paper clips are attracted to the iron nail tip when current is switched ON. Paper clips drop immediately when switch is opened (OFF).',
 'Electric current flowing through a coil produces a magnetic field.',
 '/togdheerLab/physics/index.php?topic=electromagnetism'),

(1, 'diffusion-in-liquids-experiment', 'Form 2 - Exp 3: Diffusion in Liquids',
 'Aim:\nTo investigate diffusion in liquids.',
 'Diffusion is the net movement of particles from a region of higher concentration to a region of lower concentration down a concentration gradient due to random thermal motion. In liquids, solute particles intermingle with solvent water molecules until a uniform concentration distribution is achieved throughout the liquid.',
 'Glass beaker, thistle funnel / long pipette, distilled water, concentrated Copper(II) sulphate solution (blue), stopwatch.',
 '1. Fill a glass beaker with distilled water.\n2. Using a long funnel, carefully pour concentrated Copper(II) sulphate solution beneath the water at the bottom of the beaker.\n3. Observe the sharp boundary initially formed between the dense blue solution and clear water.\n4. Leave the beaker undisturbed and observe the movement of blue particles over time.\n5. Note how the blue color gradually spreads upward throughout the beaker until uniform.',
 'The intense blue color spreads slowly upward from the bottom, turning the entire liquid uniformly light blue.',
 'A distinct boundary separates clear water and blue solution at t = 0. Blue copper sulphate particles move upward against gravity due to diffusion. Increasing temperature accelerates diffusion rate.',
 'Particles move from regions of high concentration to low concentration until evenly mixed.',
 '/togdheerLab/physics/index.php?topic=diffusion_liquids'),

-- CHEMISTRY (Subject 2)
(2, 'acid-base-titration', 'Acid-Base Titration',
 'To determine the concentration of a sodium hydroxide (NaOH) solution by titrating it against standard hydrochloric acid (HCl).',
 'Titration is a technique where a solution of known concentration (titrant) is used to determine the concentration of an unknown solution (analyte). The neutralization reaction is: HCl + NaOH -> NaCl + H2O. A pH indicator is used to detect the endpoint.',
 'Burette, pipette, conical flask, indicator (phenolphthalein), HCl solution (0.1 M), NaOH solution (unknown concentration).',
 '1. Clean and fill the burette with standard HCl solution.\n2. Pipette 10ml of NaOH solution into a clean conical flask.\n3. Add 2 drops of phenolphthalein indicator to the NaOH (solution turns pink).\n4. Titrate by slowly adding HCl from the burette while swirling the flask.\n5. Stop when the pink color just disappears permanently.',
 'The volume of HCl needed to neutralize the base is noted. Calculate concentration using M1V1 = M2V2.',
 'The solution turns from pink to clear instantly at the endpoint.',
 'The exact molarity of the NaOH solution was determined using acid-base neutralization parameters.',
 '/togdheerLab/chemistry/index.php?topic=titration'),

(2, 'periodic-table-exp', 'Interactive Periodic Table Exploration',
 'To identify trends (atomic radius, electronegativity, ionization energy) across periods and groups of the Periodic Table.',
 'The properties of elements repeat periodically when arranged by atomic number. Electronegativity increases across a period and decreases down a group.',
 'Virtual Periodic Table interface.',
 '1. Select elements in different periods.\n2. Observe values for electronegativity and atomic radius.\n3. Compare elements down Group 1 and across Period 2.',
 'Trends match theoretical values: Halogens are highly electronegative; Alkali metals are least electronegative.',
 'Atomic radius decreases from left to right across a period and increases down a group.',
 'The periodic law is demonstrated through consistent group and period characteristics.',
 '/togdheerLab/chemistry/index.php?topic=periodic-table'),

(2, 'reagent-mixer-exp', 'Exothermic and Gas-Producing Chemical Reactions',
 'To observe chemical changes, gas production, and color variations by mixing different reagents.',
 'Chemical reactions change the molecular structure of inputs. Signs of a reaction include temperature shift (exothermic/endothermic), gas release (bubbles), precipitation, or color transition.',
 'Virtual Beaker, HCl acid, NaOH base, Sodium Carbonate, Copper Sulfate, Ammonia.',
 '1. Fill the beaker with Sodium Carbonate.\n2. Slowly pour hydrochloric acid (HCl) into the beaker.\n3. Observe the formation of bubbles.\n4. Change reagents to Copper Sulfate and add ammonia, noting the color transformation.',
 'Effervescence is observed with Sodium Carbonate and HCl, releasing CO2. Copper Sulfate + Ammonia creates a deep royal blue complex.',
 'Liquid inside the beaker changes color dynamically and releases rising gas bubbles under high temperatures.',
 'The reactions demonstrate clear visual proofs of chemical changes, gaseous decomposition, and coordination complexes.',
 '/togdheerLab/chemistry/index.php?topic=mixer'),

(2, 'filtration-experiment', '1: Filtration Experiment',
 'Aim:\nTo separate an insoluble solid from a liquid.\nExample: Separating sand from water.',
 'Filtration is a mechanical separation process used to separate insoluble solids from liquids. The mixture is poured onto filter paper placed inside a funnel; liquid molecules pass through porous paper as filtrate while insoluble solid particles are retained as residue.',
 'Filter funnel, Filter paper, Beaker, Glass rod, Conical flask, Sand and Water mixture.',
 '1. Fold the filter paper and place it in the funnel.\n2. Pour the sand-water mixture through the funnel.\n3. Collect the liquid that passes through (filtrate).',
 'Clear water is successfully collected in the conical flask while sand particles remain trapped inside the filter paper cone.',
 'Sand remains on the filter paper (residue).\nClear water collects in the flask (filtrate).',
 'Filtration separates insoluble solids from liquids',
 '/togdheerLab/chemistry/index.php?topic=filtration'),

(2, 'evaporation-experiment', '2: Evaporation Experiment',
 'Aim:\nTo obtain a soluble solid from a solution.\nExample: Obtaining salt from salt solution.',
 'Evaporation is a technique used to separate a soluble solid solute from a liquid solvent solution by applying thermal energy. Heating causes liquid water to vaporize into gas, leaving solute crystals behind.',
 'Evaporating dish, Tripod stand, Wire gauze, Bunsen burner, Beaker, Salt solution.',
 '1. Pour salt solution into an evaporating dish.\n2. Heat gently until water evaporates.\n3. Collect the remaining salt crystals.',
 'Water undergoes liquid-to-gas phase transition, yielding pure dry salt crystals in the evaporating dish.',
 'Water changes into vapour.\nSalt crystals remain.',
 'Evaporation separates dissolved solids from liquids',
 '/togdheerLab/chemistry/index.php?topic=evaporation'),

(2, 'crystallization-experiment', '3: Crystallization Experiment',
 'Aim:\nTo obtain pure crystals from a solution.',
 'Crystallization is a separation and purification process used to obtain pure solid crystals from a solution. Heating concentrates the solution to saturation; upon cooling, the solubility decreases rapidly, causing pure solid crystals to precipitate out in structured crystal lattices.',
 'Beaker, Evaporating dish, Bunsen burner, Filter paper, Funnel.',
 '1. Heat the solution to concentrate it.\n2. Allow it to cool.\n3. Crystals form.\n4. Filter and dry the crystals.',
 'Pure solid crystals precipitate out upon cooling and are isolated via filtration.',
 'Solid crystals appear.',
 'Crystallization produces pure crystals.',
 '/togdheerLab/chemistry/index.php?topic=crystallization'),

(2, 'simple-distillation-experiment', '4: Simple Distillation Experiment',
 'Aim:\nTo separate a solvent from a solution.\nExample: Obtaining pure water from salt water.',
 'Simple distillation is a physical separation process used to separate a liquid solvent from a non-volatile dissolved solute based on differences in boiling point. Heating vaporizes the volatile solvent, which travels through a Liebig condenser where cold water cools it back into a pure liquid distillate collected in a receiver flask.',
 'Distillation flask, Thermometer, Condenser, Receiver, Heat source.',
 '1. Heat the solution in the flask.\n2. Water evaporates.\n3. Vapour condenses in the condenser.\n4. Collect pure water.',
 'Pure solvent water is vaporized, condensed, and collected as pure liquid in the receiver flask, leaving non-volatile solutes behind.',
 'A colourless liquid is collected.',
 'Distillation separates liquids based on different boiling point',
 '/togdheerLab/chemistry/index.php?topic=distillation'),

-- BIOLOGY (Subject 3)
(3, 'plant-photosynthesis', 'Effect of Light Intensity on Photosynthesis',
 'To investigate how light intensity affects the rate of photosynthesis in an aquatic plant (Elodea).',
 'Photosynthesis is the process by which green plants use light energy to synthesize food. Rate of photosynthesis can be measured by counting oxygen bubbles produced per minute. Rate increases with light intensity up to a saturation point.',
 'Aquatic plant (Elodea), beaker of water, lamp, meter ruler, sodium bicarbonate (source of CO2).',
 '1. Place Elodea in a beaker of water containing a pinch of sodium bicarbonate.\n2. Position a light source at 50 cm distance from the beaker.\n3. Allow the plant to acclimatize for 5 minutes.\n4. Count the number of oxygen bubbles released from the cut stem in 1 minute.\n5. Repeat at distances of 40 cm, 30 cm, 20 cm, and 10 cm.',
 'Bubble count increases as the light source is placed closer to the beaker.',
 'Closer light sources (higher intensity) trigger rapid bubble production.',
 'Light intensity is a limiting factor of photosynthesis; increasing intensity increases the rate of reaction up to a maximum limit.',
 '/togdheerLab/biology/index.php?topic=plant-growth'),

(3, 'microscope-observation', 'Cell Observation under a Virtual Microscope',
 'To observe and compare animal cells (cheek cells) and plant cells (onion epidermal cells) under high magnification.',
 'Plant cells have a rigid cell wall, large central vacuole, and plastids (chloroplasts), which are absent in animal cells. Both contain a nucleus, cytoplasm, and cell membrane.',
 'Compound microscope, onion skin, cheek swab, glass slides, cover slips, iodine solution, methylene blue.',
 '1. Prepare a thin slice of onion peel, place on slide, add iodine drop, cover with cover slip.\n2. swab inner cheek, rub on slide, add methylene blue drop, cover.\n3. Place slides under microscope lens.\n4. Focus under low power, then switch to high power.',
 'Onion cells show cell walls and rectangular patterns; cheek cells appear irregular and circular with a distinct central nucleus.',
 'Methylene blue highlights cheek cell nuclei; Iodine colors onion cell starch/walls yellow-brown.',
 'Plant cells have defined boundary walls while animal cells are bound only by a flexible membrane.',
 '/togdheerLab/biology/index.php?topic=microscope'),

(3, 'plant-growth-exp', 'Ecology Variables Affecting Plant Stems',
 'To monitor how watering frequency and solar intensity affect plant cell growth and prevent wilting.',
 'Plants require balanced sunlight, water, and CO2 for healthy photosynthesis. Sub-optimal conditions trigger cellular dehydration (plasmolysis) or root rot due to waterlogged soil.',
 'Virtual growing pots, sunlight intensity selectors, water level regulators.',
 '1. Set both light and water to Optimal levels and trigger growth.\n2. Observe stem length and flower bloom after 5 days.\n3. Change conditions to Dehydrated or Overwatered and record differences.',
 'Optimal inputs yield full vertical growth and flower blooms. Lack of water triggers stem collapse and dry browning.',
 'The plant stem grows dynamically, either blooming or wilting based on external variables.',
 'Water and sunlight are critical resources that must be balanced to ensure successful vascular plant development.',
 '/togdheerLab/biology/index.php?topic=plant-growth'),

-- MATHEMATICS (Subject 4)
(4, 'quadratic-solving-exp', 'Graphical Analysis of Quadratic Roots',
 'To solve quadratic equations of the form Ax^2 + Bx + C = 0 and analyze root properties.',
 'Quadratic equations yield parabolic curves. Real roots occur where the parabola intersects the x-axis. Complex roots occur if the parabola does not cross the x-axis.',
 'Quadratic solver control block, graphing grid.',
 '1. Input coefficients A=1, B=-2, C=-3.\n2. Solve to find the roots graphically and mathematically.\n3. Input coefficients that yield a negative discriminant and observe.',
 'For A=1, B=-2, C=-3, the discriminant is 16 and real roots are found at x = 3 and x = -1.',
 'Parabola shapes open upwards for positive A coefficients and shift coordinates dynamically.',
 'The roots correspond to the points of x-intercepts, confirming the discriminant determines root traits.',
 '/togdheerLab/mathematics/index.php?topic=quadratic'),

(4, 'function-plotting-exp', 'Wave Behaviors of Trigonometric Functions',
 'To study amplitude, frequency, and offset shifts in sin(x) and cos(x) graphs.',
 'Trigonometric functions are periodic and map circular coordinates. Sweeping X values maps y heights forming smooth continuous waveforms.',
 'Function plotter Cartesian screen, sweep sliders.',
 '1. Select the sine wave y = sin(x) equation.\n2. Drag the sweep slider from left to right and record x and y coordinates.\n3. Swap to y = cos(x) and observe phase shifts.',
 'Sine and cosine curves oscillate continuously between -1 and +1 values.',
 'Yellow marker indicators trace the coordinates along green curve paths.',
 'Sine waves are periodic functions showing identical values at intervals of 2pi.',
 '/togdheerLab/mathematics/index.php?topic=plotter'),

(4, 'geometry-sandbox-exp', 'Geometric Angle Construction and Measurement',
 'To construct triangle vectors and measure vertex angles using virtual instruments.',
 'A protractor measures rotational angles in degrees. The sum of angles in any Euclidean triangle always equals exactly 180 degrees.',
 'Interactive geometry canvas, rotatable protractor tool.',
 '1. Draw a right-angled triangle with vertices A, B, and C.\n2. Align the virtual protractor center with vertex A.\n3. Rotate the protractor scale to align with vector AC and read the angle degrees.',
 'The protractor successfully measures angles, showing the right angle at 90 degrees.',
 'The protractor scale highlights lines from 0 to 180 degrees overlaying the black canvas shape.',
 'Virtual instruments can accurately verify geometric theorems, confirming angle sums are consistent.',
 '/togdheerLab/mathematics/index.php?topic=geometry')
ON DUPLICATE KEY UPDATE title=title;

-- Seed Quiz Questions (Increased to 5 per subject = 20 total)
INSERT INTO quiz_questions (subject_id, question, option_a, option_b, option_c, option_d, correct_option, explanation)
VALUES 
-- PHYSICS (Subject 1)
(1, 'What is the SI unit of electric resistance?', 'Volt', 'Ampere', 'Ohm', 'Watt', 'C', 'The Ohm is the SI unit of resistance, defined by Ohm\'s Law: R = V/I.'),
(1, 'Which law states that for every action there is an equal and opposite reaction?', 'Newton\'s First Law', 'Newton\'s Second Law', 'Newton\'s Third Law', 'Law of Conservation of Energy', 'C', 'Newton\'s Third Law states that action and reaction are equal and opposite.'),
(1, 'What is the acceleration due to gravity on Earth?', '9.8 m/s²', '8.9 m/s²', '12.4 m/s²', '1.6 m/s²', 'A', 'On Earth, gravity accelerates falling bodies at approximately 9.8 meters per second squared.'),
(1, 'What term describes the resistance of an object to any change in its state of motion?', 'Friction', 'Inertia', 'Velocity', 'Momentum', 'B', 'Inertia is the tendency of objects to resist changes in velocity, described in Newton''s First Law.'),
(1, 'What is the rate of change of displacement called?', 'Speed', 'Acceleration', 'Velocity', 'Momentum', 'C', 'Velocity is displacement divided by time, which includes direction, unlike speed.'),

-- CHEMISTRY (Subject 2)
(2, 'What is the pH of a neutral solution?', '0', '7', '14', '1', 'B', 'A pH of 7 is neutral (e.g. pure water). Values below 7 are acidic, above 7 are basic.'),
(2, 'Which of the following is the chemical formula for common salt?', 'HCl', 'NaOH', 'NaCl', 'H2O', 'C', 'Sodium Chloride (NaCl) is common table salt.'),
(2, 'An element with atomic number 11 is in which group of the periodic table?', 'Group 1', 'Group 2', 'Group 17', 'Group 18', 'A', 'Atomic number 11 is Sodium (Na), which has 1 valence electron and belongs to Group 1.'),
(2, 'Which gas is produced when Sodium Carbonate reacts with Hydrochloric Acid?', 'Oxygen', 'Hydrogen', 'Carbon Dioxide', 'Nitrogen', 'C', 'Acid reacting with metal carbonates decomposes to produce Carbon Dioxide (CO2) gas.'),
(2, 'What is the name of the indicator that turns bright pink in basic/alkaline solutions?', 'Methyl Orange', 'Phenolphthalein', 'Litmus', 'Bromothymol Blue', 'B', 'Phenolphthalein remains colorless in acids, but shifts to deep pink/magenta in bases.'),

-- BIOLOGY (Subject 3)
(3, 'Which organelle is known as the powerhouse of the cell?', 'Nucleus', 'Mitochondria', 'Chloroplast', 'Ribosome', 'B', 'Mitochondria generate chemical energy (ATP) for the cell, earning them this nickname.'),
(3, 'What pigment gives plants their green color and absorbs light for photosynthesis?', 'Carotene', 'Xanthophyll', 'Chlorophyll', 'Melanin', 'C', 'Chlorophyll absorbs blue and red wavelengths, reflecting green light.'),
(3, 'How many chromosomes are in a normal human somatic cell?', '23', '46', '92', '12', 'B', 'Normal human cells have 46 chromosomes (23 pairs).'),
(3, 'What rigid outer layer is present in plant cells but completely absent in animal cells?', 'Cell Membrane', 'Cell Wall', 'Cytoplasm', 'Nuclear Envelope', 'B', 'Plant cells have cell walls made of cellulose for structural support, which animal cells lack.'),
(3, 'What is the name of the process by which cell division results in four daughter cells each with half the chromosomes?', 'Mitosis', 'Meiosis', 'Binary Fission', 'Budding', 'B', 'Meiosis creates gametes (sperm/egg) with haploid numbers, while mitosis creates identical diploid cells.'),

-- MATHEMATICS (Subject 4)
(4, 'What is the derivative of x^2 with respect to x?', 'x', '2x', '2', 'x^3 / 3', 'B', 'Using the power rule, d/dx(x^n) = n*x^(n-1), so d/dx(x^2) = 2x.'),
(4, 'What is the value of sin(90 degrees)?', '0', '0.5', '1', 'sqrt(2)/2', 'C', 'Sin(90) reaches the maximum value of 1 on the unit circle.'),
(4, 'If a triangle has sides 3, 4, and 5, what is its area?', '6', '12', '10', '15', 'A', 'It is a right triangle (3^2 + 4^2 = 5^2). Area = 1/2 * base * height = 1/2 * 3 * 4 = 6.'),
(4, 'What is the discriminant of the quadratic equation x^2 - 2x - 3 = 0?', '8', '12', '16', '4', 'C', 'D = b^2 - 4ac = (-2)^2 - 4(1)(-3) = 4 + 12 = 16.'),
(4, 'What is the period of the function y = sin(x) in radians?', 'pi/2', 'pi', '2 * pi', '3 * pi / 2', 'C', 'The standard sine wave repeats its shape every 2pi radians (360 degrees).')
ON DUPLICATE KEY UPDATE question=question;

-- Seed Formula Library (Increased to 4 per subject = 16 total)
INSERT INTO formula_library (subject_id, title, formula, description)
VALUES 
-- PHYSICS
(1, 'Ohm\'s Law', 'V = I * R', 'Calculates voltage where I is current in Amps and R is resistance in Ohms.'),
(1, 'Newton\'s Second Law', 'F = m * a', 'Force is equal to mass times acceleration.'),
(1, 'Kinetic Energy', 'KE = 0.5 * m * v^2', 'Energy of an object in motion with mass m and velocity v.'),
(1, 'Time Period of Pendulum', 'T = 2 * pi * sqrt(L / g)', 'Calculates time period of a simple pendulum from string length L and gravity g.'),

-- CHEMISTRY
(2, 'pH Calculation', 'pH = -log[H+]', 'Measures acidity or basicity as the negative log of hydrogen ion concentration.'),
(2, 'Ideal Gas Law', 'P * V = n * R * T', 'Relates pressure, volume, moles, gas constant, and temperature of an ideal gas.'),
(2, 'Neutralization Titration', 'M1 * V1 = M2 * V2', 'Relates concentration and volumes of reacting acids and bases at neutralization.'),
(2, 'Density formula', 'd = m / V', 'Calculates density as mass per unit volume.'),

-- BIOLOGY
(3, 'Photosynthesis equation', '6CO2 + 6H2O + Light -> C6H12O6 + 6O2', 'Chemical reaction converting carbon dioxide and water into glucose and oxygen.'),
(3, 'Cellular Respiration', 'C6H12O6 + 6O2 -> 6CO2 + 6H2O + 36 ATP', 'Aerobic respiration breakdown of glucose to generate cell energy.'),
(3, 'Magnification Ratio', 'Magnification = Image Size / Actual Size', 'Calculates magnifying power of a microscope lens.'),
(3, 'Cardiac Output', 'CO = Heart Rate * Stroke Volume', 'Calculates volume of blood pumped by the heart per minute.'),

-- MATHEMATICS
(4, 'Quadratic Formula', 'x = (-b ± sqrt(b^2 - 4ac)) / 2a', 'Finds roots of the quadratic equation ax^2 + bx + c = 0.'),
(4, 'Pythagorean Theorem', 'a^2 + b^2 = c^2', 'In a right-angled triangle, the square of the hypotenuse is equal to the sum of squares of the other two sides.'),
(4, 'Area of Circle', 'A = pi * r^2', 'Calculates planar surface area of a circle with radius r.'),
(4, 'Slope of Line', 'm = (y2 - y1) / (x2 - x1)', 'Calculates slope gradient passing through two coordinate points.')
ON DUPLICATE KEY UPDATE title=title;
