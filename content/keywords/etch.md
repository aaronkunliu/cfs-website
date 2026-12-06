Etching is a critical semiconductor fabrication step that selectively removes material to transfer patterns from photoresist masks onto underlying layers, creating transistors, interconnects, and device structures.



Fundamental Etch Types

Wet Etching

Uses liquid chemicals to dissolve material through chemical reactions.

Process Mechanism:

- Wafer immersion or spray with reactive chemical solution
- Chemical reaction: $\text{SiO}_2 + 6\text{HF} \rightarrow \text{H}_2\text{SiF}_6 + 2\text{H}_2\text{O}$
- Isotropic etching (equal rate in all directions)

Etch Rate Equation (Arrhenius):

$$
R = R_0 \cdot e^{-\frac{E_a}{k_B T}}
$$

Where:

- $R$ = Etch rate $(\text{nm/min})$
- $R_0$ = Pre-exponential factor
- $E_a$ = Activation energy $(\text{eV})$
- $k_B$ = Boltzmann constant $(8.617 \times 10^{-5}\ \text{eV/K})$
- $T$ = Temperature $(\text{K})$

Characteristics:

- Isotropy: Etches equally in all directions
  - Lateral etch rate $\approx$ Vertical etch rate
  - Causes undercutting: $U = R \cdot t$ where $t$ = time
- Selectivity: Excellent (can exceed 1000:1)
- Cost: Low equipment and operational costs
- Throughput: High (batch processing possible)
- Resolution limit: $\gtrsim 1\ \mu\text{m}$ due to isotropic nature

Common Wet Etch Chemistries:

| Material | Etchant | Reaction |
|----------|---------|----------|
| $\text{SiO}_2$ | HF (49%) or BOE | $\text{SiO}_2 + 6\text{HF} \rightarrow \text{H}_2\text{SiF}_6 + 2\text{H}_2\text{O}$ |
| Si | KOH, TMAH | $\text{Si} + 2\text{OH}^- + 2\text{H}_2\text{O} \rightarrow \text{SiO}_2(\text{OH})_2^{2-} + 2\text{H}_2$ |
| Al | $\text{H}_3\text{PO}_4$ | $2\text{Al} + 6\text{H}^+ \rightarrow 2\text{Al}^{3+} + 3\text{H}_2$ |
| Organics | Piranha ($\text{H}_2\text{SO}_4 + \text{H}_2\text{O}_2$) | Oxidative decomposition |



Dry Etching (Plasma Etching)

Uses ionized gases (plasma) to remove material through physical, chemical, or combined mechanisms.

Plasma Fundamentals:

$$
\text{Plasma Density: } n_e \approx n_i \sim 10^{9} - 10^{12}\ \text{cm}^{-3}
$$

$$
\text{Electron Temperature: } T_e \sim 1-10\ \text{eV}
$$

$$
\text{Debye Length: } \lambda_D = \sqrt{\frac{\varepsilon_0 k_B T_e}{n_e e^2}}
$$

Three Etch Mechanisms:

1. Physical Sputtering (Ion Milling)
   - Mechanism: Momentum transfer from ions to surface atoms
   - Sputter yield: $Y = \frac{\text{atoms removed}}{\text{incident ion}}$
   - Energy threshold: $E_{th} \sim 20-50\ \text{eV}$
   - Profile: Highly anisotropic
   - Selectivity: Poor (all materials sputter)

2. Chemical (Plasma) Etching
   - Mechanism: Reactive radicals form volatile products
   - Example: $\text{Si} + 4\text{F}^* \rightarrow \text{SiF}_4 \uparrow$
   - Profile: Isotropic (radicals have no directionality)
   - Selectivity: Excellent (chemistry-dependent)

3. Reactive Ion Etching (RIE)
   - Mechanism: Synergistic ion + radical etching
   - Profile: Anisotropic with good selectivity
   - Dominant in modern semiconductor manufacturing



Reactive Ion Etching (RIE) — The Workhorse

Process Mechanism

Synergistic Etch Enhancement:

$$
R_{RIE} > R_{physical} + R_{chemical}
$$

The combined etch rate exceeds the sum of individual mechanisms due to:

- Ion bombardment creates reactive surface sites
- Ion energy assists desorption of reaction products
- Ions break chemical bonds, lowering activation energy

Ion-Enhanced Etching Model:

$$
R = \frac{J_i \cdot Y_{ie} + J_n \cdot S \cdot \nu \cdot \exp\left(-\frac{E_a}{k_B T}\right)}{n_s}
$$

Where:

- $J_i$ = Ion flux $(\text{cm}^{-2}\text{s}^{-1})$
- $Y_{ie}$ = Ion-enhanced yield
- $J_n$ = Neutral radical flux
- $S$ = Sticking coefficient
- $\nu$ = Attempt frequency
- $n_s$ = Surface atom density

Key Process Parameters

RF Power and Plasma Density:

$$
P_{RF} = \frac{1}{2} V_{RF} \cdot I_{RF} \cdot \cos(\phi)
$$

- Higher power $\rightarrow$ Higher plasma density $\rightarrow$ Higher etch rate
- Typical: $100-2000\ \text{W}$ for 300mm wafers

DC Self-Bias Voltage:

$$
V_{dc} \approx -\frac{V_{pp}}{2} \cdot \left(1 - \frac{A_{ground}}{A_{electrode}}\right)
$$

- Controls ion bombardment energy
- Typical range: $-50$ to $-500\ \text{V}$

Chamber Pressure Effects:

| Pressure | Ion Energy | Mean Free Path | Profile |
|----------|------------|----------------|---------|
| Low ($< 10\ \text{mTorr}$) | High | Long | Anisotropic |
| Medium ($10-100\ \text{mTorr}$) | Medium | Medium | Mixed |
| High ($> 100\ \text{mTorr}$) | Low | Short | Isotropic |

Mean Free Path:

$$
\lambda = \frac{k_B T}{\sqrt{2} \pi d^2 P}
$$

Where:

- $d$ = Molecular diameter $(\sim 3-5\ \text{Å})$
- $P$ = Pressure



Advanced Etch Techniques

High-Density Plasma (HDP) Etch

Inductively Coupled Plasma (ICP):

$$
\vec{E}_{induced} = -\frac{\partial \vec{B}}{\partial t}
$$

- Decouples plasma generation (ICP coil) from ion acceleration (substrate bias)
- Achieves: $n_e > 10^{11}\ \text{cm}^{-3}$
- Independent control of ion flux and ion energy

Advantages:

- High etch rates: $> 1\ \mu\text{m/min}$
- Low pressure operation: $1-20\ \text{mTorr}$
- Excellent anisotropy
- Reduced plasma damage (lower ion energy)

Atomic Layer Etching (ALE)

Self-Limiting Process:

$$
\text{Etch Per Cycle (EPC)} = \frac{\Delta \text{thickness}}{\text{cycle}} \approx 0.5-2\ \text{Å/cycle}
$$

ALE Cycle Steps:

1. Surface Modification (Adsorption)
   - $\text{Si}_{(s)} + \text{Cl}_{2(g)} \rightarrow \text{Si-Cl}_{(ads)}$
   - Self-limiting monolayer formation
   - Saturation dose: $\sim 10^{15}\ \text{cm}^{-2}$

2. Purge
   - Remove excess reactants
   - Typical: $\text{Ar}$ or $\text{N}_2$ purge

3. Removal (Activation)
   - $\text{Si-Cl}_{(ads)} + \text{Ar}^+ \rightarrow \text{SiCl}_x \uparrow$
   - Ion energy window: $E_{th} < E_{ion} < E_{sputter}$
   - Removes only modified layer

4. Purge
   - Remove etch products

Energy Window for ALE:

$$
E_{threshold}^{modified} < E_{ion} < E_{threshold}^{bulk}
$$

Typical window: $20-60\ \text{eV}$

Deep Reactive Ion Etching (DRIE) — Bosch Process

Alternating Steps:

1. Etch Phase:
   - Gas: $\text{SF}_6$
   - Reaction: $\text{Si} + 6\text{F}^* \rightarrow \text{SiF}_6$
   - Duration: $5-15\ \text{s}$

2. Passivation Phase:
   - Gas: $\text{C}_4\text{F}_8$
   - Deposits: $(\text{CF}_2)_n$ fluoropolymer
   - Duration: $2-10\ \text{s}$

Aspect Ratio Achievement:

$$
AR = \frac{\text{Depth}}{\text{Width}} > 50:1
$$

Scallop Size:

$$
S \approx 2 \cdot R_{lateral} \cdot t_{etch}
$$

Where:

- $S$ = Scallop depth
- $R_{lateral}$ = Lateral etch rate during etch phase
- $t_{etch}$ = Etch phase duration


Etch Chemistries

Silicon Etching

Fluorine-Based:

$$
\text{Si} + 4\text{F} \rightarrow \text{SiF}_4 \uparrow \quad (\Delta H = -1615\ \text{kJ/mol})
$$

- Gases: $\text{SF}_6$, $\text{CF}_4$, $\text{NF}_3$
- High etch rate, isotropic tendency
- Product $\text{SiF}_4$: Boiling point $= -86°\text{C}$

Chlorine-Based:

$$
\text{Si} + 2\text{Cl}_2 \rightarrow \text{SiCl}_4 \uparrow \quad (\Delta H = -657\ \text{kJ/mol})
$$

- Gases: $\text{Cl}_2$, $\text{BCl}_3$
- More anisotropic than fluorine
- Product $\text{SiCl}_4$: Boiling point $= 57°\text{C}$

Bromine-Based:

$$
\text{Si} + 2\text{Br}_2 \rightarrow \text{SiBr}_4 \uparrow
$$

- Gas: $\text{HBr}$
- Highest anisotropy
- Strong sidewall passivation

Silicon Dioxide Etching

Fluorocarbon Chemistry:

$$
\text{SiO}_2 + 4\text{F}^* + \text{C}^* \rightarrow \text{SiF}_4 + \text{CO}_2
$$

Selectivity Mechanism:

$$
\frac{R_{\text{SiO}_2}}{R_{\text{Si}}} \propto \frac{[\text{F}]}{[\text{C}]}
$$

- Low F/C ratio $\rightarrow$ Polymer deposition on Si, oxide continues etching
- Gases: $\text{C}_4\text{F}_8$, $\text{CHF}_3$, $\text{C}_2\text{F}_6$

Typical Selectivities:

| Process | $\text{SiO}_2$:Si | $\text{SiO}_2$:$\text{Si}_3\text{N}_4$ |
|---------|-------------------|----------------------------------------|
| $\text{CF}_4/\text{H}_2$ | 15:1 | 3:1 |
| $\text{CHF}_3$ | 30:1 | 10:1 |
| $\text{C}_4\text{F}_8/\text{CO}$ | 50:1 | 15:1 |

Metal Etching

Aluminum:

$$
\text{Al} + 3\text{Cl} \rightarrow \text{AlCl}_3 \uparrow
$$

- Challenge: Native $\text{Al}_2\text{O}_3$ (use $\text{BCl}_3$ to reduce)
- Corrosion: Post-etch $\text{AlCl}_3 + \text{H}_2\text{O} \rightarrow \text{Al(OH)}_3 + \text{HCl}$

Tungsten:

$$
\text{W} + 6\text{F} \rightarrow \text{WF}_6 \uparrow
$$

- Gases: $\text{SF}_6$, $\text{NF}_3$, $\text{CF}_4/\text{O}_2$

Copper Challenge:

$$
\text{CuCl}_2 \text{ (nonvolatile below } 500°\text{C)}
$$

- Cannot dry etch effectively
- Solution: Damascene process (deposit in trench, CMP planarize)



Critical Metrics and Equations

Etch Rate

$$
R = \frac{\Delta d}{\Delta t} \quad [\text{nm/min or Å/s}]
$$

Measurement Methods:

- Ellipsometry: $\Delta$, $\Psi$ changes
- Interferometry: Fringe counting
- Profilometry: Step height

Selectivity

$$
S_{A:B} = \frac{R_A}{R_B}
$$

Requirements by Application:

| Application | Typical Selectivity Required |
|-------------|------------------------------|
| Gate etch | $> 50:1$ (poly:oxide) |
| Contact etch | $> 20:1$ (oxide:Si) |
| Via etch | $> 10:1$ (oxide:metal) |
| STI etch | $> 100:1$ (Si:mask) |

Anisotropy

$$
A = 1 - \frac{R_{lateral}}{R_{vertical}}
$$

- $A = 1$: Perfectly anisotropic (vertical sidewalls)
- $A = 0$: Perfectly isotropic
- $A < 0$: Lateral etch exceeds vertical (undercutting)

Profile Angle:

$$
\theta = \arctan\left(\frac{R_{vertical}}{R_{lateral}}\right) = \arctan\left(\frac{1}{1-A}\right)
$$

Uniformity

Within-Wafer Non-Uniformity (WIWNU):

$$
\text{WIWNU} = \frac{\sigma}{\bar{R}} \times 100\% = \frac{\sqrt{\frac{1}{n}\sum_{i=1}^{n}(R_i - \bar{R})^2}}{\bar{R}} \times 100\%
$$

Range-Based:

$$
\text{Uniformity} = \frac{R_{max} - R_{min}}{R_{max} + R_{min}} \times 100\%
$$

- Target: $< 3\%$ for advanced nodes

Aspect Ratio Dependent Etching (ARDE)

$$
\frac{R(AR)}{R_0} = \frac{1}{1 + \frac{AR}{AR_c}}
$$

Where:

- $AR$ = Aspect ratio (depth/width)
- $AR_c$ = Critical aspect ratio (process-dependent)
- $R_0$ = Etch rate at $AR = 0$

Knudsen Transport (High AR):

$$
\text{Conductance} \propto \frac{1}{AR^2}
$$



Process Challenges at Advanced Nodes

Atomic-Scale Precision

Feature Size Evolution:

| Node | Gate Length | Atoms Across |
|------|-------------|--------------|
| 14nm | ~20nm | ~40 Si atoms |
| 7nm | ~10nm | ~20 Si atoms |
| 3nm | ~5nm | ~10 Si atoms |

Required EPC Precision:

$$
\sigma_{EPC} < 0.5\ \text{Å} \quad (\sim 0.1\ \text{monolayer})
$$

Line Edge Roughness (LER)

$$
\text{LER} = 3\sigma_{edge}
$$

Impact on Variability:

$$
\frac{\sigma_{V_{th}}}{V_{th}} \propto \frac{\text{LER}}{W_{gate}}
$$

As $W_{gate} \rightarrow 10\ \text{nm}$, even $\text{LER} = 2\ \text{nm}$ causes $20\%$ variation.

3D Architectures

Gate-All-Around (GAA) Nanosheet Requirements:

- Isotropic recess of sacrificial SiGe: $R_{SiGe} >> R_{Si}$
- Selectivity needed: $> 100:1$
- Uniformity across nanosheet stack: $< 1\%$

High Aspect Ratio Contacts (HARC):

$$
AR > 30:1 \text{ for DRAM}
$$

$$
AR > 70:1 \text{ for 3D NAND}
$$



Equipment and Process Control

Chamber Design

Parallel Plate RIE:

    ┌─────────────────────────┐
    │   Grounded Electrode    │ ← Top (showerhead/gas inlet)
    ├─────────────────────────┤
    │                         │
    │        Plasma           │
    │                         │
    ├─────────────────────────┤
    │    Powered Electrode    │ ← Wafer sits here
    └───────────┬─────────────┘
                │
    ┌───────────▼─────────────┐
    │     RF Power Supply     │ ← Drives bottom electrode
    └─────────────────────────┘




    


ICP Chamber:


    ┌─────────────────────────┐
    │      ICP RF Coil        │ ← Plasma Generation
    ├─────────────────────────┤
    │    Dielectric Window    │
    ├─────────────────────────┤
    │        Plasma           │
    ├─────────────────────────┤
    │    Wafer (Biased)       │ ← Ion Acceleration
    └─────────────────────────┘

    ┌─────────────────────────┐
    │    ICP RF Coil          │ ← Plasma Generation
    ├─────────────────────────┤
    │   Dielectric Window     │ ← Top (quartz/ceramic)
    ├─────────────────────────┤
    │                         │
    │        Plasma           │ ← High density (>10¹¹ cm⁻³)
    │                         │
    ├─────────────────────────┤
    │    Powered Electrode    │ ← Wafer (bias RF for ion energy)
    └───────────┬─────────────┘
                │
    ┌───────────▼─────────────┐
    │    Bias RF Power        │ ← Independent ion energy control
    └─────────────────────────┘

Endpoint Detection

Optical Emission Spectroscopy (OES):

$$
I(\lambda) \propto n_i \cdot A_{ij} \cdot g_i \cdot e^{-E_i/k_B T_e}
$$

Monitor specific wavelengths:

- Si: $288\ \text{nm}$
- SiF: $440\ \text{nm}$
- CO: $484\ \text{nm}$
- CN: $387\ \text{nm}$

Mass Spectrometry:

- Monitor etch products ($\text{SiF}_4$, $\text{SiCl}_4$, $\text{CO}_2$)
- Detect interface transitions

Advanced Process Control (APC)

Run-to-Run Control:

$$
\text{Recipe}_{n+1} = \text{Recipe}_n + K \cdot (\text{Target} - \text{Measured}_n)
$$

Virtual Metrology:

$$
\text{CD}_{predicted} = f(\text{OES}, P, T, \text{RF}, \text{Flow}, ...)
$$



Summary Tables

Etch Process Comparison

| Parameter | Wet Etch | RIE | ICP | ALE |
|-----------|----------|-----|-----|-----|
| Profile | Isotropic | Anisotropic | Anisotropic | Anisotropic |
| Selectivity | Excellent | Good | Good | Excellent |
| Damage | None | Medium | Low | Minimal |
| Rate | High | Medium | High | Low |
| Precision | Low | Medium | Medium | Atomic |
| Cost | Low | Medium | High | High |

Key Equations Summary

| Metric | Equation |
|--------|----------|
| Etch Rate | $R = \Delta d / \Delta t$ |
| Selectivity | $S = R_A / R_B$ |
| Anisotropy | $A = 1 - R_L/R_V$ |
| Uniformity | $U = \sigma/\bar{R} \times 100\%$ |
| Debye Length | $\lambda_D = \sqrt{\varepsilon_0 k_B T_e / n_e e^2}$ |
| Mean Free Path | $\lambda = k_B T / (\sqrt{2} \pi d^2 P)$ |