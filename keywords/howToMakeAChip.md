Semiconductor Chip Manufacturing: A Complete Guide

Overview

Semiconductor chip manufacturing is one of the most sophisticated and precise manufacturing processes ever developed. This document provides a comprehensive guide following the complete fabrication flow from raw silicon wafer to finished integrated circuit.



Manufacturing Process Flow

```
Start → Oxidation → Photolithography → Etching → Implantation → Metal Deposition
                                                                        ↓
Wire Bonding ← Die Attach ← Dicing ← EDS ← Polishing ←────────────────┘
      ↓
Encapsulation → Testing → Packaging → Finish
```

---

Stage 1: Start — Silicon Wafer Preparation

1.1 Raw Material Selection

- Primary Material: Ultra-pure silicon ($Si$)
- Purity Requirement: 99.9999999% (nine nines purity)
- Crystal Structure: Single-crystal (monocrystalline) silicon
- Wafer Diameters: 
  - 200mm (8-inch) — Legacy nodes
  - 300mm (12-inch) — Current standard
  - 450mm (18-inch) — Future development

1.2 Czochralski Process

The Czochralski method grows single-crystal silicon ingots:

$$
\text{Pull Rate} \approx 1-2 \text{ mm/min}
$$

$$
\text{Ingot Mass} = \pi r^2 h \rho_{Si}
$$

Where:
- $r$ = radius of ingot (typically 150mm for 300mm wafers)
- $h$ = height of ingot (1-2 meters)
- $\rho_{Si}$ = density of silicon ($2.33 \text{ g/cm}^3$)

Process Parameters:
- Melting Point: $T_m = 1414°C$
- Growth Temperature: $T \approx 1425°C$
- Rotation Speed: $\omega \approx 10-30 \text{ rpm}$
- Atmosphere: Argon (inert)

1.3 Wafer Specifications

| Parameter | Specification |
|-----------|---------------|
| Thickness | $725 \pm 15 \text{ μm}$ |
| Total Thickness Variation (TTV) | $< 5 \text{ μm}$ |
| Surface Roughness ($R_a$) | $< 0.5 \text{ nm}$ |
| Flatness | $< 1 \text{ μm}$ |
| Resistivity | $1-20 \text{ Ω·cm}$ |

---

Stage 2: Oxidation

2.1 Purpose

- Creates insulating layer ($SiO_2$)
- Gate oxide for transistors
- Masking layer for subsequent processes
- Surface passivation

2.2 Oxidation Chemistry

Dry Oxidation:
$$
Si + O_2 \xrightarrow{\Delta} SiO_2
$$

Wet Oxidation:
$$
Si + 2H_2O \xrightarrow{\Delta} SiO_2 + 2H_2
$$

2.3 Deal-Grove Model

Oxide thickness growth follows the Deal-Grove equation:

$$
x_{ox}^2 + A \cdot x_{ox} = B(t + \tau)
$$

Where:
- $x_{ox}$ = oxide thickness
- $A$ = linear rate constant
- $B$ = parabolic rate constant
- $t$ = oxidation time
- $\tau$ = time offset for initial oxide

Limiting Cases:

For thin oxides (linear regime):
$$
x_{ox} = \frac{B}{A}(t + \tau)
$$

For thick oxides (parabolic regime):
$$
x_{ox} = \sqrt{B(t + \tau)}
$$

2.4 Process Parameters

- Dry Oxidation Temperature: $T = 900-1200°C$
- Wet Oxidation Temperature: $T = 900-1100°C$
- Oxide Quality: 
  - Dry: Higher quality, slower growth
  - Wet: Lower quality, faster growth (5-10× faster)
- Typical Gate Oxide Thickness: 
  - Modern: $1-5 \text{ nm}$ (using ALD $HfO_2$)
  - Legacy: $10-100 \text{ nm}$ ($SiO_2$)

---

Stage 3: Photolithography

3.1 Overview

Photolithography transfers circuit patterns onto the wafer using light-sensitive materials.

Key Components:
- Photoresist: Light-sensitive polymer coating
- Mask/Reticle: Pattern template (typically 4× magnification)
- Exposure System: Light source + optics
- Developer: Chemical to remove exposed/unexposed resist

3.2 Resolution Limits

The minimum feature size is governed by the Rayleigh criterion:

$$
CD_{min} = k_1 \cdot \frac{\lambda}{NA}
$$

Where:
- $CD_{min}$ = minimum critical dimension
- $k_1$ = process factor (typically $0.25-0.8$)
- $\lambda$ = wavelength of light
- $NA$ = numerical aperture of lens system

Depth of Focus:
$$
DOF = k_2 \cdot \frac{\lambda}{NA^2}
$$

3.3 Light Sources Evolution

| Generation | Wavelength ($\lambda$) | Source | Min Feature |
|------------|------------------------|--------|-------------|
| G-line | $436 \text{ nm}$ | Mercury | $500 \text{ nm}$ |
| I-line | $365 \text{ nm}$ | Mercury | $350 \text{ nm}$ |
| KrF | $248 \text{ nm}$ | Excimer Laser | $180 \text{ nm}$ |
| ArF | $193 \text{ nm}$ | Excimer Laser | $65 \text{ nm}$ |
| ArF Immersion | $193 \text{ nm}$ | Excimer Laser | $38 \text{ nm}$ |
| EUV | $13.5 \text{ nm}$ | Plasma | $< 7 \text{ nm}$ |

3.4 EUV Lithography Details

Light Generation:
- Tin ($Sn$) droplets irradiated by $CO_2$ laser
- Plasma emission at $\lambda = 13.5 \text{ nm}$
- Power: $> 250W$ at wafer level

Optical System:
- All reflective optics (no materials transparent at EUV)
- Multilayer mirrors: $Mo/Si$ Bragg reflectors
- Reflectivity per mirror: $\approx 70\%$
- Total system reflectivity: $\approx 4\%$ (after 6+ mirrors)

Throughput:
$$
\text{Wafers per hour} = \frac{3600}{\frac{A_{wafer}}{A_{field}} \cdot t_{exposure} + t_{overhead}}
$$

3.5 Photolithography Process Steps

1. Priming: HMDS vapor treatment for adhesion
2. Coating: Spin-coat photoresist
   - Thickness: $t = K \cdot \frac{c}{\sqrt{\omega}}$
   - Where $c$ = concentration, $\omega$ = spin speed
3. Soft Bake: $90-120°C$, drives off solvents
4. Alignment: Overlay accuracy $< 2 \text{ nm}$
5. Exposure: Light through mask
6. Post-Exposure Bake (PEB)**: Activates chemically amplified resists
7. Development: Remove exposed (positive) or unexposed (negative) resist
8. Hard Bake: $120-150°C$, hardens remaining resist

---

Stage 4: Etching

4.1 Purpose

Selectively removes material where photoresist has been removed, transferring patterns into underlying layers.

4.2 Wet Etching

Characteristics:
- Isotropic (equal etch rate in all directions)
- High selectivity achievable
- Simple equipment

Silicon Etch:
$$
Si + 6HF + 2HNO_3 \rightarrow H_2SiF_6 + 2HNO_2 + 2H_2O
$$

Oxide Etch (Buffered HF):
$$
SiO_2 + 6HF \rightarrow H_2SiF_6 + 2H_2O
$$

Etch Rate:
$$
R = A \cdot e^{-E_a/k_BT}
$$

Where:
- $E_a$ = activation energy
- $k_B$ = Boltzmann constant
- $T$ = temperature

4.3 Dry Etching (RIE/Plasma Etching)

Advantages:
- Anisotropic (directional)
- Better critical dimension control
- Required for features $< 1 \text{ μm}$

Etch Rate:
$$
ER = \frac{\text{Material Removed}}{\text{Time}} = \frac{\Delta h}{\Delta t}
$$

Selectivity:
$$
S = \frac{ER_{target}}{ER_{mask}}
$$

Aspect Ratio:
$$
AR = \frac{\text{Depth}}{\text{Width}}
$$

Modern processes achieve $AR > 100:1$

4.4 Plasma Chemistry

| Material | Etch Gas | Products |
|----------|----------|----------|
| Silicon | $SF_6$, $Cl_2$ | $SiF_4$, $SiCl_4$ |
| $SiO_2$ | $CF_4$, $CHF_3$ | $SiF_4$, $CO_2$ |
| Silicon Nitride | $CF_4$, $CHF_3$ | $SiF_4$, $N_2$ |
| Aluminum | $Cl_2$, $BCl_3$ | $AlCl_3$ |
| Copper | $Cl_2$ + CMP | $CuCl_2$ |

---

Stage 5: Ion Implantation

5.1 Purpose

Introduces dopant atoms into silicon to modify electrical properties and create n-type or p-type regions.

5.2 Dopant Types

N-type Dopants:
- Phosphorus ($P$): $E_d = 0.045 \text{ eV}$
- Arsenic ($As$): $E_d = 0.054 \text{ eV}$
- Antimony ($Sb$): $E_d = 0.039 \text{ eV}$

P-type Dopants:
- Boron ($B$): $E_a = 0.045 \text{ eV}$
- Indium ($In$): $E_a = 0.16 \text{ eV}$

5.3 Implantation Physics

Ion Energy:
$$
E = qV
$$

Where:
- $E$ = kinetic energy (typically $1-500 \text{ keV}$)
- $q$ = ion charge
- $V$ = acceleration voltage

Dose:
$$
\Phi = \frac{I \cdot t}{q \cdot A}
$$

Where:
- $\Phi$ = dose (ions/cm²)
- $I$ = beam current
- $t$ = implant time
- $A$ = implanted area

Typical Dose Range: $10^{11}$ to $10^{16}$ ions/cm²

5.4 Depth Distribution

The implanted profile follows a Gaussian distribution:

$$
N(x) = \frac{\Phi}{\sqrt{2\pi} \Delta R_p} \exp\left[-\frac{(x-R_p)^2}{2\Delta R_p^2}\right]
$$

Where:
- $N(x)$ = concentration at depth $x$
- $R_p$ = projected range (mean depth)
- $\Delta R_p$ = straggle (standard deviation)

Projected Range (LSS Theory):
$$
R_p \approx \frac{E}{S_n(E) + S_e(E)}
$$

Where:
- $S_n$ = nuclear stopping power
- $S_e$ = electronic stopping power

5.5 Post-Implant Annealing

Purpose:
- Repair crystal damage
- Activate dopants electrically
- Diffuse dopants to desired profile

Annealing Methods:
- Furnace Anneal: $900-1100°C$, 30-60 minutes
- Rapid Thermal Anneal (RTA): $1000-1100°C$, 1-60 seconds
- Laser Anneal: $> 1300°C$, nanoseconds, surface only

Diffusion Coefficient:
$$
D = D_0 \exp\left(-\frac{E_a}{k_BT}\right)
$$

Diffusion Length:
$$
L_D = 2\sqrt{Dt}
$$

---

Stage 6: Metal Deposition

6.1 Purpose

Creates conductive interconnects and contacts between transistors and external circuits.

6.2 Interconnect Materials

| Material | Resistivity ($\mu\Omega \cdot cm$) | Application |
|----------|-----------------------------------|-------------|
| Aluminum | $2.65$ | Legacy interconnects |
| Copper | $1.68$ | Modern interconnects |
| Tungsten | $5.6$ | Contacts, vias |
| Cobalt | $6.2$ | Advanced contacts |
| Ruthenium | $7.1$ | Future nodes |

6.3 Physical Vapor Deposition (PVD/Sputtering)

Sputter Yield:
$$
Y = \frac{\text{Atoms Ejected}}{\text{Incident Ions}}
$$

Deposition Rate:
$$
R_{dep} = \frac{Y \cdot J \cdot M}{\rho \cdot N_A}
$$

Where:
- $J$ = ion flux
- $M$ = atomic mass
- $\rho$ = film density
- $N_A$ = Avogadro's number

6.4 Chemical Vapor Deposition (CVD)

Tungsten CVD:
$$
WF_6 + 3H_2 \xrightarrow{300-400°C} W + 6HF
$$

Copper CVD (Cu precursor):
$$
Cu(hfac)_2 + H_2 \rightarrow Cu + 2H(hfac)
$$

Growth Regimes:
- Reaction-limited: $R \propto e^{-E_a/k_BT}$
- Mass-transport limited: $R \propto \sqrt{D}$

6.5 Atomic Layer Deposition (ALD)

Characteristics:
- Self-limiting surface reactions
- Atomic-level thickness control
- Excellent conformality

Growth per Cycle:
$$
GPC \approx 0.5-2 \text{ Å/cycle}
$$

Example: $Al_2O_3$ ALD
- Pulse 1: $TMA + Surface \rightarrow Al(CH_3)_x + CH_4$
- Purge
- Pulse 2: $H_2O + Al(CH_3)_x \rightarrow Al_2O_3 + CH_4$
- Purge

6.6 Damascene Process (Copper Interconnects)

Single Damascene:
1. Deposit dielectric
2. Etch trenches
3. Deposit barrier ($TaN/Ta$)
4. Deposit copper seed
5. Electroplate copper
6. CMP to remove excess

Dual Damascene:
1. Deposit dielectric
2. Etch vias and trenches simultaneously
3. Fill with copper
4. CMP planarization

Electroplating Current Density:
$$
J = \frac{n \cdot F \cdot R_{dep} \cdot \rho}{M}
$$

Where:
- $n$ = electrons per atom
- $F$ = Faraday constant ($96,485$ C/mol)

---

Stage 7: Polishing (CMP)

7.1 Overview

Chemical-Mechanical Planarization creates atomically flat surfaces required for multilayer interconnect fabrication.

7.2 Preston Equation

Material removal rate:

$$
MRR = K_p \cdot P \cdot V
$$

Where:
- $K_p$ = Preston coefficient (material/process dependent)
- $P$ = down pressure
- $V$ = relative velocity

7.3 CMP Parameters

| Parameter | Typical Value |
|-----------|---------------|
| Down Force | $1-7 \text{ psi}$ |
| Platen Speed | $30-100 \text{ rpm}$ |
| Carrier Speed | $30-100 \text{ rpm}$ |
| Slurry Flow | $100-300 \text{ mL/min}$ |
| Removal Rate | $100-1000 \text{ nm/min}$ |

7.4 Slurry Components

- **Abrasives**: $SiO_2$, $Al_2O_3$, $CeO_2$ nanoparticles
- **Oxidizers**: $H_2O_2$, $KIO_3$
- **Complexing Agents**: Citric acid, glycine
- **Surfactants**: pH control, particle dispersion
- **Particle Size**: $20-200 \text{ nm}$

7.5 Planarization Efficiency

$$
PE = \frac{Step_{initial} - Step_{final}}{Step_{initial}} \times 100\%
$$

Target: $PE > 95\%$

---

Stage 8: Electrical Die Sorting (EDS)

8.1 Purpose

Tests every die on the wafer to identify defects before costly packaging.

8.2 Test Types

- Parametric Testing: Measures electrical parameters
  - Threshold voltage: $V_{th}$
  - Drive current: $I_{on}$
  - Leakage current: $I_{off}$
  - Breakdown voltage: $V_{BD}$

- Functional Testing: Verifies circuit operation
  - Memory array tests
  - Logic function tests
  - Speed binning

8.3 Key Metrics

On-Current (NMOS):
$$
I_{on} = \frac{W}{L} \cdot \mu_n \cdot C_{ox} \cdot \frac{(V_{GS} - V_{th})^2}{2}
$$

Subthreshold Swing:
$$
SS = \frac{\partial V_{GS}}{\partial (\log I_D)} \approx 60 \text{ mV/decade (ideal at 300K)}
$$

On/Off Ratio:
$$
\frac{I_{on}}{I_{off}} > 10^6 \text{ (typical target)}
$$

8.4 Yield Calculation

Poisson Model:
$$
Y = e^{-D \cdot A}
$$

Murphy's Model:
$$
Y = \left(\frac{1 - e^{-D \cdot A}}{D \cdot A}\right)^2
$$

Where:
- $Y$ = yield
- $D$ = defect density (defects/cm²)
- $A$ = die area

---

Stage 9: Dicing

9.1 Purpose

Separates individual dies from the wafer.

9.2 Dicing Methods

Blade Dicing:
- Diamond-coated blade
- Kerf width: $20-50 \text{ μm}$
- Speed: $10-100 \text{ mm/s}$

Laser Dicing:
- Kerf width: $< 10 \text{ μm}$
- No mechanical stress
- Higher throughput

Stealth Dicing:
- Internal laser modification
- Zero kerf loss
- Best for thin wafers

9.3 Die Dimensions

$$
\text{Dies per Wafer} = \frac{\pi \cdot (D/2 - E)^2}{A_{die}} - \frac{\pi \cdot D}{2\sqrt{2 \cdot A_{die}}}
$$

Where:
- $D$ = wafer diameter
- $E$ = edge exclusion
- $A_{die}$ = die area

Example (300mm wafer, 100mm² die):
$$
N_{die} \approx \frac{\pi \cdot (150-3)^2}{100} - \frac{\pi \cdot 300}{2\sqrt{200}} \approx 650 \text{ dies}
$$

---

Stage 10: Die Attach

10.1 Purpose

Bonds the die to the package substrate or leadframe.

10.2 Attachment Methods

Epoxy Die Attach:
- Conductive ($Ag$-filled) or non-conductive
- Cure temperature: $150-175°C$
- Bond line thickness: $20-50 \text{ μm}$

Eutectic Die Attach:
- $Au$-$Si$ eutectic: $363°C$
- $Au$-$Sn$: $280°C$
- Superior thermal conductivity

Solder Die Attach:
- $Pb$-$Sn$, $Sn$-$Ag$-$Cu$ (SAC)
- Melting point: $183-221°C$

10.3 Thermal Resistance

$$
R_{th} = \frac{t}{k \cdot A}
$$

Where:
- $t$ = bond line thickness
- $k$ = thermal conductivity
- $A$ = die area

Thermal Conductivity Values:
| Material | $k$ (W/m·K) |
|----------|-------------|
| Silver epoxy | $2-25$ |
| $Au$-$Si$ eutectic | $27$ |
| Copper | $400$ |
| Diamond | $2000$ |

---

Stage 11: Wire Bonding

11.1 Purpose

Creates electrical connections between die bond pads and package leads.

11.2 Wire Materials

| Material | Diameter | Application |
|----------|----------|-------------|
| Gold ($Au$) | $15-50 \text{ μm}$ | Premium, reliability |
| Copper ($Cu$) | $15-50 \text{ μm}$ | Cost-effective |
| Silver ($Ag$) | $15-25 \text{ μm}$ | LED, power |
| Aluminum ($Al$) | $25-500 \text{ μm}$ | Power devices |

11.3 Bonding Methods

Thermosonic Ball Bonding:
- First bond: Ball (on die pad)
- Second bond: Stitch/wedge (on lead)
- Temperature: $150-220°C$
- Ultrasonic frequency: $60-140 \text{ kHz}$

Ultrasonic Wedge Bonding:
- Both bonds are wedge type
- Room temperature possible
- Used for aluminum wire

11.4 Wire Bond Parameters

Wire Length:
$$
L_{wire} = \sqrt{(x_2-x_1)^2 + (y_2-y_1)^2 + h_{loop}^2}
$$

Loop Height: $75-200 \text{ μm}$ typical

Wire Resistance:
$$
R_{wire} = \rho \cdot \frac{L}{\pi r^2}
$$

Ball Diameter:
$$
D_{ball} \approx 2.5 \times d_{wire}
$$

---

Stage 12: Encapsulation

12.1 Purpose

Protects the die and wire bonds from environmental damage, mechanical stress, and provides electrical insulation.

12.2 Molding Compound Properties

| Property | Typical Value |
|----------|---------------|
| Filler content | $70-90\%$ ($SiO_2$) |
| CTE | $8-20 \text{ ppm/°C}$ |
| $T_g$ | $150-180°C$ |
| Thermal conductivity | $0.7-3 \text{ W/m·K}$ |
| Moisture absorption | $< 0.3\%$ |

12.3 Transfer Molding Process

Key Parameters:
- Mold Temperature: $T_m = 175-185°C$
- Transfer Pressure: $P = 50-100 \text{ kg/cm}^2$
- Transfer Time: $10-20 \text{ s}$
- Cure Time: $60-120 \text{ s}$

Cure Kinetics (Kamal Model):
$$
\frac{d\alpha}{dt} = (k_1 + k_2\alpha^m)(1-\alpha)^n
$$

Where:
- $\alpha$ = degree of cure
- $k_1, k_2$ = rate constants
- $m, n$ = reaction orders

---

Stage 13: Testing

13.1 Test Levels

- Final Test (FT): Full functional and parametric
- Burn-in: Accelerated stress testing
- System-Level Test (SLT): Application-level verification

13.2 Test Coverage

$$
\text{Test Coverage} = \frac{\text{Detected Faults}}{\text{Total Possible Faults}} \times 100\%
$$

Target: $> 99\%$

13.3 Defect Metrics

Defective Parts per Million (DPPM):
$$
DPPM = \frac{\text{Failures}}{\text{Units Tested}} \times 10^6
$$

Target: $< 10$ DPPM for automotive, $< 100$ DPPM for consumer

13.4 Reliability Testing

Electromigration (Black's Equation):
$$
MTTF = A \cdot J^{-n} \cdot e^{E_a/k_BT}
$$

Where:
- $J$ = current density
- $n$ = current exponent ($\approx 2$)
- $E_a$ = activation energy ($\approx 0.7$ eV for Cu)

Acceleration Factor:
$$
AF = \exp\left[\frac{E_a}{k_B}\left(\frac{1}{T_{use}} - \frac{1}{T_{stress}}\right)\right]
$$

---

Stage 14: Packaging

14.1 Package Types

Traditional:
- DIP (Dual In-line Package)
- QFP (Quad Flat Package)
- BGA (Ball Grid Array)

Advanced
- WLCSP (Wafer Level Chip Scale Package)
- FCBGA (Flip Chip BGA)
- 2.5D/3D Integration

14.2 Package Thermal Performance

Thermal Resistance Network:
$$
R_{th,ja} = R_{th,jc} + R_{th,cs} + R_{th,sa}
$$

Where:
- $R_{th,ja}$ = junction-to-ambient
- $R_{th,jc}$ = junction-to-case
- $R_{th,cs}$ = case-to-sink
- $R_{th,sa}$ = sink-to-ambient

Junction Temperature:
$$
T_j = T_a + P_d \cdot R_{th,ja}
$$

14.3 Electrical Performance

Parasitic Inductance:
$$
L_{pkg} = \frac{\mu_0}{\pi} \cdot l \cdot \left[\ln\left(\frac{2l}{r}\right) - 1\right]
$$

Parasitic Capacitance:
$$
C_{pkg} = \frac{\varepsilon_0 \varepsilon_r A}{d}
$$

14.4 Advanced Packaging

Through-Silicon Via (TSV):
- Diameter: $5-50 \text{ μm}$
- Depth: $50-200 \text{ μm}$
- Aspect ratio: $10:1$ to $20:1$
- Resistance: $< 50 \text{ mΩ}$

Chiplet Integration:
$$
\text{Interconnect Density} = \frac{N_{IO}}{A_{interface}}
$$

Modern interposers: $> 10,000$ connections/mm²

---

Transistor Scaling: Moore's Law

Technology Nodes

$$
\text{Gate Length} \approx 0.7^n \times L_0
$$

Where $n$ = number of generations

| Node | Year | Gate Length | Transistors/mm² |
|------|------|-------------|-----------------|
| 180nm | 1999 | $180 \text{ nm}$ | $1.5M$ |
| 90nm | 2003 | $50 \text{ nm}$ | $6M$ |
| 45nm | 2007 | $25 \text{ nm}$ | $24M$ |
| 22nm | 2012 | $14 \text{ nm}$ | $55M$ |
| 14nm | 2014 | $8 \text{ nm}$ | $100M$ |
| 7nm | 2018 | $5 \text{ nm}$ | $200M$ |
| 5nm | 2020 | $3 \text{ nm}$ | $300M$ |
| 3nm | 2022 | $2 \text{ nm}$ | $400M$ |
| 2nm | 2025 | $1.5 \text{ nm}$ | $500M$+ |

Dennard Scaling

Classical Scaling Rules ($\kappa$ = scaling factor):

| Parameter | Scaling |
|-----------|---------|
| Dimension ($L$, $W$, $t_{ox}$) | $1/\kappa$ |
| Voltage ($V$) | $1/\kappa$ |
| Current ($I$) | $1/\kappa$ |
| Capacitance ($C$) | $1/\kappa$ |
| Delay ($\tau$) | $1/\kappa$ |
| Power per device ($P$) | $1/\kappa^2$ |
| Power density | $1$ (constant) |

Post-Dennard Era (after ~2005):
- Voltage scaling stopped ($V_{DD} \approx 0.7-1.0V$)
- Power density increasing
- Multi-core became necessary

---

Manufacturing Economics

Cost Structure

Wafer Cost:
$$
C_{wafer} = C_{equipment} + C_{materials} + C_{labor} + C_{overhead}
$$

Die Cost:
$$
C_{die} = \frac{C_{wafer}}{N_{die} \cdot Y}
$$

Chip Cost:
$$
C_{chip} = C_{die} + C_{packaging} + C_{test}
$$

Fab Economics

| Item | Leading Edge (3nm) |
|------|-------------------|
| Fab Construction | $\$20-25B$ |
| EUV Machine | $\$150-200M$ |
| Wafer Cost | $\$15,000-20,000$ |
| Mask Set | $\$10-15M$ |
| Monthly Capacity | $50,000-100,000$ wafers |

---

Summary: Complete Process Flow

```
┌─────────────────────────────────────────────────────────────────┐
│  FRONT-END-OF-LINE (FEOL) - Transistor Fabrication              │
├─────────────────────────────────────────────────────────────────┤
│  1. Start (Wafer Prep)                                          │
│     └─→ Czochralski growth → Slicing → Polishing               │
│  2. Oxidation                                                   │
│     └─→ Thermal SiO₂ growth (gate oxide, isolation)            │
│  3. Photolithography                                            │
│     └─→ Pattern transfer: Resist → Expose → Develop            │
│  4. Etching                                                     │
│     └─→ Remove material: Wet or Dry (RIE)                      │
│  5. Ion Implantation                                            │
│     └─→ Dope silicon: n-type (P, As) / p-type (B)             │
│                                                                 │
│  BACK-END-OF-LINE (BEOL) - Interconnect Fabrication            │
├─────────────────────────────────────────────────────────────────┤
│  6. Metal Deposition                                            │
│     └─→ PVD, CVD, ALD, Electroplating                          │
│  7. Polishing (CMP)                                             │
│     └─→ Planarize for multi-layer interconnects                │
│                                                                 │
│  TESTING & ASSEMBLY                                             │
├─────────────────────────────────────────────────────────────────┤
│  8. EDS (Electrical Die Sorting)                                │
│     └─→ Wafer-level test, yield mapping                        │
│  9. Dicing                                                      │
│     └─→ Blade/Laser cutting into individual dies               │
│  10. Die Attach                                                 │
│     └─→ Bond die to package substrate                          │
│  11. Wire Bonding                                               │
│     └─→ Connect die pads to package leads                      │
│  12. Encapsulation                                              │
│     └─→ Mold compound protection                               │
│  13. Testing                                                    │
│     └─→ Final test, burn-in, reliability                       │
│  14. Packaging → Finish                                         │
│     └─→ Mark, singulate, ship                                  │
└─────────────────────────────────────────────────────────────────┘
```

---

Key Equations Summary

| Process | Key Equation |
|---------|--------------|
| Oxidation | $x_{ox}^2 + Ax_{ox} = B(t+\tau)$ |
| Lithography Resolution | $CD = k_1 \cdot \frac{\lambda}{NA}$ |
| Implantation Profile | $N(x) = \frac{\Phi}{\sqrt{2\pi}\Delta R_p}e^{-\frac{(x-R_p)^2}{2\Delta R_p^2}}$ |
| CMP Removal | $MRR = K_p \cdot P \cdot V$ |
| Yield | $Y = e^{-D \cdot A}$ |
| Thermal | $T_j = T_a + P_d \cdot R_{th}$ |
| Electromigration | $MTTF = AJ^{-n}e^{E_a/k_BT}$ |

---