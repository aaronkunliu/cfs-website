Cost Modeling

Cost modeling quantifies the expenses of fabricating integrated circuits—from raw wafer to tested die. It informs technology roadmap decisions, fab investments, product pricing, and yield improvement prioritization.

1. Major Cost Components

1.1 Capital Equipment (40–50% of Total Cost)

This dominates leading-edge economics. A modern advanced-node fab costs $20–30 billion to construct.

Key equipment categories and approximate costs:
• EUV lithography scanners: $150–380M each (a fab may need 15–20)
• DUV immersion scanners: $50–80M
• Deposition tools (CVD, PVD, ALD): $3–10M each
• Etch systems: $3–8M each
• Ion implanters: $5–15M
• Metrology/inspection: $2–20M per tool
• CMP systems: $3–5M

Capital cost allocation formula:

Cost per wafer pass = (Tool cost × Depreciation rate) / (Throughput × Utilization × Uptime × Hours/year)

Where:
• Depreciation: Typically 5–7 years
• Utilization targets: 85–95% for expensive tools

1.2 Masks/Reticles

A complete mask set for a leading-edge process (7nm and below) costs $10–15 million or more.

EUV mask cost drivers:
• Reflective multilayer blanks (not transmissive glass)
• Defect-free requirements at smaller dimensions
• Complex pellicle technology

Mask cost per die = Total mask set cost / Total production volume

1.3 Materials and Consumables (15–25%)

• Process gases: Silane, ammonia, fluorine chemistries, noble gases
• Chemicals: Photoresists (EUV resists are expensive), developers, CMP slurries, cleaning chemistries
• Substrates: 300mm wafers ($100–500+ depending on spec)
• Targets/precursors: For deposition processes

1.4 Facilities (10–15%)

• Cleanroom: Class 1 or better for critical areas
• Ultrapure water: 18.2 MΩ·cm resistivity requirement
• HVAC and vibration control: Critical for lithography
• Power consumption: 100–150+ MW continuously for leading fabs
• Waste treatment: Environmental compliance costs

1.5 Labor (10–15%)

Varies significantly by geography:
• Direct fab operators and technicians
• Process and equipment engineers
• Maintenance, quality, and yield engineers

2. Yield Modeling

Yield is the most critical variable, converting wafer cost into die cost:

Cost per die = Cost per wafer / (Dies per wafer × Y)

Where Y is the yield (fraction of good dies).

2.1 Yield Models

Poisson Model (Random Defects):

Y = e^(-D₀ × A)

Where:
• D₀ = Defect density (defects/cm²)
• A = Die area (cm²)

Negative Binomial Model (Clustered Defects):

Y = (1 + D₀ × A / α)^(-α)

Where α = Clustering parameter (higher values approach Poisson)

Murphy's Model:

Y = ((1 - e^(-D₀ × A)) / (D₀ × A))²

2.2 Yield Components

• Random defect yield (Y_random): Particles, contamination
• Systematic yield (Y_systematic): Design-process interactions, hotspots
• Parametric yield (Y_parametric): Devices failing electrical specs

Combined yield:

Y_total = Y_random × Y_systematic × Y_parametric

2.3 Yield Benchmarks

• Mature processes: 90%+ yields
• New leading-edge: Start at 30–50%, ramp over 12–24 months

3. Dies Per Wafer Calculation

Gross dies per wafer (rectangular approximation):

Dies_gross = π × (D/2)² / A_die

Where:
• D = Wafer diameter (mm)
• A_die = Die area (mm²)

More accurate formula (accounting for edge loss):

Dies_good = (π × D²) / (4 × A_die) - (π × D) / √(2 × A_die)

For 300mm wafer:
• Usable area: ~70,000 mm² (after edge exclusion)

4. Cost Scaling by Technology Node

• 28nm: $3,000–4,000 per wafer (mature, high yield)
• 14/16nm: $5,000–7,000 (FinFET transition)
• 7nm: $9,000–12,000 (EUV introduction, limited layers)
• 5nm: $15,000–17,000 (more EUV layers)
• 3nm: $18,000–22,000 (GAA transistors, high EUV count)
• 2nm: $25,000+ (backside power, nanosheet complexity)

4.1 Cost Per Transistor Trend

Historical Moore's Law economics:
• Cost reduction per node ≈ 30%

Current reality (sub-7nm):
• Cost reduction per node ≈ 10–20%

5. Worked Example

Assumptions:
• Wafer size: 300mm
• Wafer cost: $15,000 (all-in manufacturing cost)
• Die size: 100 mm²
• Good dies per wafer: ~600 (after edge loss)
• Yield: 85%

Calculation:

Good dies = 600 × 0.85 = 510

Cost per die = $15,000 / 510 = $29.41

Yield Sensitivity:
• 95% yield → 570 good dies → $26.32 per die
• 85% yield → 510 good dies → $29.41 per die
• 75% yield → 450 good dies → $33.33 per die
• 60% yield → 360 good dies → $41.67 per die

Impact: A 25-point yield drop (85% → 60%) increases unit cost by 42%.

6. Regional Cost Variations

• Taiwan/Korea: Moderate labor, low-moderate power, dense supply chain
• US: High labor, high incentives (CHIPS Act), developing supply chain
• Europe: High labor, high power, limited supply chain

US cost premium ≈ 20–40% vs Taiwan

7. Advanced Packaging Economics

Packaging Options:
• Interposers: Silicon (expensive) vs. organic (cheaper)
• Bonding: Hybrid bonding enables fine pitch but has yield challenges
• Technologies: CoWoS, InFO, EMIB (each with different cost structures)

Compound Yield for chiplet architectures with N dies:

Y_package = Y₁ × Y₂ × ... × Yₙ

Example (4 chiplets, each 95% yield):

Y_package = 0.95⁴ = 0.814 = 81.4%

8. Cost Modeling Methodologies

Activity-Based Costing (ABC):

Total Cost = Σ (Activityᵢ × Cost Driverᵢ)

Learning Curve Model:

Cₙ = C₁ × n^(-b)

Where:
• Cₙ = Cost of the n-th unit
• C₁ = Cost of the first unit
• b = Learning exponent (typically 0.1–0.3 for semiconductors)

9. Key Cost Metrics Summary

• Cost per Wafer = CapEx + OpEx + Materials + Labor + Facilities
• Cost per Die = Cost per Wafer / (Dies per Wafer × Yield)
• Cost per Transistor = Cost per Die / Transistors per Die
• Cost per mm² = Cost per Wafer / (Usable Wafer Area × Yield)

10. Current Industry Trends

• EUV cost trajectory: More EUV layers per node; High-NA EUV ($350M+ per tool) arriving for 2nm
• Sustainability costs: Carbon neutrality requirements, water recycling mandates
• Supply chain reshoring: Government subsidies changing cost calculus
• 3D integration: Shifts cost from transistor scaling to packaging
• Mature node scarcity: 28nm–65nm capacity tightening, prices rising
