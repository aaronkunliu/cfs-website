  Cost Modeling:

 
   1. Overview

Cost modeling quantifies the expenses of fabricating integrated circuits—from raw wafer to tested die. It informs technology roadmap decisions, fab investments, product pricing, and yield improvement prioritization.



   2. Major Cost Components

    2.1 Capital Equipment (40–50% of Total Cost)

This dominates leading-edge economics. A modern advanced-node fab costs  $20–30 billion  to construct.

 Key equipment categories and approximate costs: 

-  EUV lithography scanners : $150–380M each (a fab may need 15–20)
-  DUV immersion scanners : $50–80M
-  Deposition tools (CVD, PVD, ALD) : $3–10M each
-  Etch systems : $3–8M each
-  Ion implanters : $5–15M
-  Metrology/inspection : $2–20M per tool
-  CMP systems : $3–5M

 Capital cost allocation formula: 

$$
Cost_{wafer} = \frac{Tool_{cost} \times Depreciation}{Throughput \times Utilization \times Uptime \times Hours}
$$

Where:

- Depreciation: Typically 5–7 years
- Utilization targets: 85–95% for expensive tools

    2.2 Masks/Reticles

A complete mask set for a leading-edge process (7nm and below) costs  $10–15 million  or more.

 EUV mask cost drivers: 

- Reflective multilayer blanks (not transmissive glass)
- Defect-free requirements at smaller dimensions
- Complex pellicle technology

 Mask cost per die: 

$$
Cost_{mask/die} = \frac{Total_{mask}}{Volume}
$$

    2.3 Materials and Consumables (15–25%)

-  Process gases : Silane, ammonia, fluorine chemistries, noble gases
-  Chemicals : Photoresists (EUV resists are expensive), developers, CMP slurries, cleaning chemistries
-  Substrates : 300mm wafers ($100–500+ depending on spec)
-  Targets/precursors : For deposition processes

    2.4 Facilities (10–15%)

-  Cleanroom : Class 1 or better for critical areas
-  Ultrapure water : 18.2 MΩ·cm resistivity requirement
-  HVAC and vibration control : Critical for lithography
-  Power consumption : 100–150+ MW continuously for leading fabs
-  Waste treatment : Environmental compliance costs

    2.5 Labor (10–15%)

Varies significantly by geography:

- Direct fab operators and technicians
- Process and equipment engineers
- Maintenance, quality, and yield engineers



   3. Yield Modeling

Yield is the most critical variable, converting wafer cost into die cost:

$$
Cost_{die} = \frac{Cost_{wafer}}{Dies_{wafer} \times Y}
$$

Where $Y$ is the yield (fraction of good dies).

    3.1 Yield Models

     3.1.1 Poisson Model (Random Defects)

$$
Y = e^{-D_0 \times A}
$$

Where:

- $D_0$ = Defect density (defects/cm²)
- $A$ = Die area (cm²)

     3.1.2 Negative Binomial Model (Clustered Defects)

$$
Y = \left(1 + \frac{D_0 \times A}{\alpha}\right)^{-\alpha}
$$

Where:

- $\alpha$ = Clustering parameter (higher values approach Poisson)

     3.1.3 Murphy's Model

$$
Y = \left(\frac{1 - e^{-D_0 \times A}}{D_0 \times A}\right)^2
$$

    3.2 Yield Components

-  Random defect yield  ($Y_{random}$): Particles, contamination
-  Systematic yield  ($Y_{systematic}$): Design-process interactions, hotspots
-  Parametric yield  ($Y_{parametric}$): Devices failing electrical specs

 Combined yield: 

$$
Y_{total} = Y_{random} \times Y_{systematic} \times Y_{parametric}
$$

    3.3 Yield Benchmarks

-  Mature processes : 90%+ yields
-  New leading-edge : Start at 30–50%, ramp over 12–24 months



   4. Dies Per Wafer Calculation

 Gross dies per wafer (rectangular approximation): 

$$
Dies_{gross} = \frac{\pi \times (D/2)^2}{A_{die}}
$$

Where:

- $D$ = Wafer diameter (mm)
- $A_{die}$ = Die area (mm²)

 More accurate formula (accounting for edge loss): 

$$
Dies_{good} = \frac{\pi D^2}{4 A_{die}} - \frac{\pi D}{\sqrt{2 A_{die}}}
$$

 For 300mm wafer: 

- Usable area: ~70,000 mm² (after edge exclusion)



   5. Cost Scaling by Technology Node

| Node | Wafer Cost (USD) | Key Cost Drivers |
|------|------------------|------------------|
| 28nm | $3,000–4,000 | Mature, high yield |
| 14/16nm | $5,000–7,000 | FinFET transition |
| 7nm | $9,000–12,000 | EUV introduction (limited layers) |
| 5nm | $15,000–17,000 | More EUV layers |
| 3nm | $18,000–22,000 | GAA transistors, high EUV count |
| 2nm | $25,000+ | Backside power, nanosheet complexity |

    5.1 Cost Per Transistor Trend

 Historical Moore's Law economics: 

- Cost reduction per node ≈ 30%

 Current reality (sub-7nm): 

- Cost reduction per node ≈ 10–20%



   6. Worked Example

    6.1 Assumptions

-  Wafer size : 300mm
-  Wafer cost : $15,000 (all-in manufacturing cost)
-  Die size : 100 mm²
-  Usable wafer area : ~70,000 mm²
-  Gross dies per wafer : ~680 (including partial dies)
-  Good dies per wafer : ~600 (after edge loss)
-  Yield : 85%

    6.2 Calculation

 Good dies: 

$$
Good_{dies} = 600 \times 0.85 = 510
$$

 Cost per die: 

$$
Cost_{die} = \frac{\$15,000}{510} = \$29.41
$$

    6.3 Yield Sensitivity Analysis

| Yield | Good Dies | Cost per Die |
|-------|-----------|--------------|
| 95% | 570 | $26.32 |
| 85% | 510 | $29.41 |
| 75% | 450 | $33.33 |
| 60% | 360 | $41.67 |
| 50% | 300 | $50.00 |

 Impact:  A 25-point yield drop (85% → 60%) increases unit cost by  42% .



   7. Regional Cost Variations

| Factor | Taiwan/Korea | US | Europe | RoW |
|--------|-------------|-----|--------|-----|
| Labor | Moderate | High | High | Low |
| Power | Low-moderate | Varies | High | Low |
| Incentives | Moderate | High (CHIPS Act) | High | Very high |
| Supply chain | Dense | Developing | Limited | Developing |

 US cost premium: 

- Premium ≈ 20–40% vs Taiwan



   8. Advanced Packaging Economics

    8.1 Packaging Options

-  Interposers : Silicon (expensive) vs. organic (cheaper)
-  Bonding : Hybrid bonding enables fine pitch but has yield challenges
-  Technologies : CoWoS, InFO, EMIB (each with different cost structures)

    8.2 Compound Yield

For chiplet architectures with $N$ dies:

$$
Y_{package} = \prod_{i=1}^{N} Y_i
$$

 Example (N = 4 chiplets, each 95% yield): 

$$
Y_{package} = 0.95^4 = 0.814 = 81.4\%
$$



   9. Cost Modeling Methodologies

    9.1 Activity-Based Costing (ABC)

Maps costs to specific process operations, then aggregates:

$$
Total_{Cost} = \sum_{i=1}^{n} (Activity_i \times CostDriver_i)
$$

    9.2 Learning Curve Model

Cost reduction with cumulative production:

$$
C_n = C_1 \times n^{-b}
$$

Where:

- $C_n$ = Cost of the $n$-th unit
- $C_1$ = Cost of the first unit
- $b$ = Learning exponent (typically 0.1–0.3 for semiconductors)



   10. Key Cost Metrics Summary

| Metric | Formula |
|--------|---------|
| Cost per Wafer | CapEx + OpEx + Materials + Labor + Facilities |
| Cost per Die | Cost per Wafer / (Dies per Wafer × Yield) |
| Cost per Transistor | Cost per Die / Transistors per Die |
| Cost per mm² | Cost per Wafer / (Usable Wafer Area × Yield) |



   11. Current Industry Trends

-  EUV cost trajectory : More EUV layers per node; High-NA EUV ($350M+ per tool) arriving for 2nm
-  Sustainability costs : Carbon neutrality requirements, water recycling mandates
-  Supply chain reshoring : Government subsidies changing cost calculus
-  3D integration : Shifts cost from transistor scaling to packaging
-  Mature node scarcity : 28nm–65nm capacity tightening, prices rising
