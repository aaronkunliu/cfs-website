Chemical Vapor Deposition (CVD) 



Fundamental Principle

CVD deposits solid films on a substrate by introducing gaseous precursors that undergo chemical reactions at or near a heated surface.

Basic Reaction Sequence


Step 1: Transport     →  Reactant gases flow to substrate
Step 2: Adsorption    →  Molecules attach to surface
Step 3: Reaction      →  Chemical bonds form solid film
Step 4: Desorption    →  By-products leave surface
Step 5: Removal       →  By-products evacuated from chamber


General CVD Reaction Formula

The general form of a CVD reaction can be expressed as:

$$
\text{Precursor Gas(es)} \xrightarrow{\Delta T, \text{Energy}} \text{Solid Film} + \text{Volatile By-products}
$$

Example Reactions

Silicon Dioxide from TEOS:

$$
\text{Si(OC}_2\text{H}_5\text{)}_4 \xrightarrow{650-750°C} \text{SiO}_2 + \text{by-products}
$$

Silicon Dioxide from Silane:

$$
\text{SiH}_4 + \text{O}_2 \xrightarrow{400-450°C} \text{SiO}_2 + 2\text{H}_2
$$

Silicon Nitride from Dichlorosilane:

$$
3\text{SiCl}_2\text{H}_2 + 4\text{NH}_3 \xrightarrow{700-800°C} \text{Si}_3\text{N}_4 + 6\text{HCl} + 6\text{H}_2
$$

Polysilicon from Silane:

$$
\text{SiH}_4 \xrightarrow{580-650°C} \text{Si} + 2\text{H}_2
$$

Tungsten from WF₆:

$$
\text{WF}_6 + 3\text{H}_2 \xrightarrow{300-400°C} \text{W} + 6\text{HF}
$$



Major CVD Variants

LPCVD (Low Pressure CVD)

- Operating Pressure: $0.1 - 10 \text{ Torr}$
- Temperature Range: $400 - 900°C$
- Processing Mode: Batch (50-200 wafers)

Characteristics:

- Excellent uniformity
- Superior step coverage
- High film quality
- Low temperature capability
- High throughput per wafer

Deposition Rate:

$$
R_{dep} = R_0 \cdot \exp\left(-\frac{E_a}{k_B T}\right) \cdot P_{precursor}
$$

Where:
- $R_{dep}$ = Deposition rate ($\text{nm/min}$)
- $R_0$ = Pre-exponential factor
- $E_a$ = Activation energy ($\text{eV}$)
- $k_B$ = Boltzmann constant ($8.617 \times 10^{-5} \text{ eV/K}$)
- $T$ = Temperature ($\text{K}$)
- $P_{precursor}$ = Precursor partial pressure

Applications:

- Low-temperature dielectrics
- Polysilicon gates
- Silicon nitride (stoichiometric $\text{Si}_3\text{N}_4$)
- High-quality thermal oxides
- TEOS oxide



PECVD (Plasma Enhanced CVD)

- Operating Pressure: $1 - 10 \text{ Torr}$
- Temperature Range: $200 - 400°C$
- Plasma Frequency: $13.56 \text{ MHz}$ (RF) or $2.45 \text{ GHz}$ (microwave)

Plasma Energy Contribution:

$$
E_{total} = E_{thermal} + E_{plasma}
$$

$$
E_{plasma} = \frac{P_{RF}}{A_{electrode} \cdot n_{ion}}
$$

Where:
- $P_{RF}$ = RF power ($\text{W}$)
- $A_{electrode}$ = Electrode area ($\text{cm}^2$)
- $n_{ion}$ = Ion density ($\text{cm}^{-3}$)

Characteristics:

- Low temperature deposition
- Good for temperature-sensitive substrates
- Tunable film stress
- Stoichiometric films (contains H)
- Batch processing capability

Film Stress Control:

$$
\sigma_{film} = \sigma_{intrinsic} + \sigma_{thermal}
$$

$$
\sigma_{thermal} = \frac{E_f}{1-\nu_f} \cdot (\alpha_s - \alpha_f) \cdot \Delta T
$$

Where:
- $E_f$ = Film Young's modulus
- $\nu_f$ = Film Poisson's ratio
- $\alpha_s, \alpha_f$ = Thermal expansion coefficients (substrate, film)
- $\Delta T$ = Temperature change

Applications:

- Passivation layers
- Interlayer dielectrics (ILD)
- Low-temperature silicon nitride
- Silicon oxynitride ($\text{SiO}_x\text{N}_y$)
- Gate dielectrics (quality insufficient)



HDP-CVD (High Density Plasma CVD)

- Operating Pressure: $1 - 10 \text{ mTorr}$
- Plasma Density: $10^{11} - 10^{12} \text{ cm}^{-3}$
- Ion Energy: $15 - 300 \text{ eV}$ (independently controlled)

Simultaneous Deposition/Sputter Mechanism:

$$
\text{Net Deposition Rate} = R_{dep} - R_{sputter}
$$

$$
\frac{D}{S} = \frac{R_{dep}}{R_{sputter}} \approx 3-6 \text{ (typical)}
$$

Gap Fill Capability:

For aspect ratio $AR$:

$$
AR = \frac{\text{Depth}}{\text{Width}} = \frac{d}{w}
$$

HDP-CVD can fill:
- $AR \leq 6:1$ without voids (standard)
- $AR \leq 10:1$ with optimization

Characteristics:

- Excellent gap-fill capability
- Simultaneous densification
- Low wet etch rate (dense films)
- High throughput
- Low damage to underlying layers

Applications:

- Shallow Trench Isolation (STI) fill
- Pre-metal dielectric (PMD)
- Inter-metal dielectric gap fill
- Gate dielectrics
- Ultra-low-k applications



ALD (Atomic Layer Deposition)

- Operating Pressure: $0.1 - 10 \text{ Torr}$
- Temperature Range: $150 - 400°C$
- Growth per Cycle: $0.5 - 1.5 \text{ Å/cycle}$

Self-Limiting Reaction Mechanism:

$$
\text{Cycle} = \text{Pulse}_A + \text{Purge} + \text{Pulse}_B + \text{Purge}
$$

Example: $\text{Al}_2\text{O}_3$ ALD

*Half-reaction A (TMA pulse):
$$
\text{Surface-OH} + \text{Al(CH}_3\text{)}_3 \rightarrow \text{Surface-O-Al(CH}_3\text{)}_2 + \text{CH}_4
$$

Half-reaction B (H₂O pulse):
$$
\text{Surface-Al(CH}_3\text{)}_2 + 2\text{H}_2\text{O} \rightarrow \text{Surface-Al(OH)}_2 + 2\text{CH}_4
$$

Film Thickness:

$$
t = n \cdot \text{GPC}
$$

Where:
- $t$ = Total film thickness ($\text{Å}$)
- $n$ = Number of cycles
- $\text{GPC}$ = Growth per cycle ($\text{Å/cycle}$)

Conformality (Step Coverage):

$$
\text{Step Coverage} = \frac{t_{sidewall}}{t_{top}} \times 100\%
$$

ALD achieves: $\text{Step Coverage} \geq 95\%$ even at $AR > 100:1$

Characteristics:

- Angstrom-level thickness control
- Perfect conformality
- Pinhole-free films
- Low temperature capability
- High throughput (slow process)

Applications:

- High-k gate dielectrics ($\text{HfO}_2$, $\text{ZrO}_2$)
- Metal barriers (TaN, TiN)
- Spacers at $\leq 7\text{nm}$ nodes
- 3D NAND word lines
- DRAM capacitor dielectrics



MOCVD (Metal-Organic CVD)

- Operating Pressure: $10 - 760 \text{ Torr}$
- Temperature Range: $300 - 800°C$
- Precursors: Metal-organic compounds

Example: GaN Growth

$$
\text{Ga(CH}_3\text{)}_3 + \text{NH}_3 \xrightarrow{1000-1100°C} \text{GaN} + 3\text{CH}_4
$$

Characteristics:

- III-V and II-VI compound semiconductors
- Precise composition control
- Heterostructure capability
- Simple precursor handling
- Low cost

Applications:

- LED epitaxy (GaN, InGaN)
- Laser diodes
- High-electron-mobility transistors (HEMTs)
- Solar cells (III-V)
- Silicon-based CMOS



Key Process Parameters

Parameter Summary Table

| Parameter | Symbol | Unit | Effect on Film |
|-----------|--------|------|----------------|
| Temperature | $T$ | $°C$ or $K$ | Reaction rate, crystallinity, density |
| Pressure | $P$ | $\text{Torr}$ | Mean free path, uniformity |
| Gas Flow | $Q$ | $\text{sccm}$ | Stoichiometry, uniformity |
| RF Power | $P_{RF}$ | $W$ | Film stress, density (PECVD) |
| Spacing | $d$ | $\text{mm}$ | Plasma characteristics |

Mean Free Path

$$
\lambda = \frac{k_B T}{\sqrt{2} \pi d^2 P}
$$

Where:
- $\lambda$ = Mean free path ($\text{cm}$)
- $d$ = Molecular diameter ($\text{cm}$)
- $P$ = Pressure ($\text{Pa}$)

At different pressures:

| Pressure | Mean Free Path |
|----------|----------------|
| $760 \text{ Torr}$ (APCVD) | $\sim 0.1 \text{ μm}$ |
| $1 \text{ Torr}$ (LPCVD) | $\sim 100 \text{ μm}$ |
| $1 \text{ mTorr}$ (HDP) | $\sim 10 \text{ cm}$ |

Knudsen Number

$$
Kn = \frac{\lambda}{L}
$$

Where $L$ = characteristic length (feature size)

- $Kn < 0.01$: Continuum flow (viscous)
- $Kn > 10$: Molecular flow (Knudsen)
- $0.01 < Kn < 10$: Transition regime

Deposition Rate Regimes

Surface Reaction Limited (Low T):

$$
R \propto \exp\left(-\frac{E_a}{k_B T}\right)
$$

Mass Transport Limited (High T):

$$
R \propto \frac{D \cdot C}{δ}
$$

Where:
- $D$ = Diffusion coefficient
- $C$ = Precursor concentration
- $δ$ = Boundary layer thickness



Materials Deposited by CVD

Dielectrics

| Material | Formula | Method | $\kappa$ Value | Application |
|----------|---------|--------|----------------|-------------|
| Silicon Dioxide | $\text{SiO}_2$ | LPCVD, PECVD, HDP | 3.9 | ILD, STI |
| Silicon Nitride | $\text{Si}_3\text{N}_4$ | LPCVD, PECVD | 7.0 | Spacers, etch stop |
| Silicon Oxynitride | $\text{SiO}_x\text{N}_y$ | PECVD | 4-6 | ARC, barrier |
| Low-k SiCOH | $\text{SiC}_x\text{O}_y\text{H}_z$ | PECVD | 2.5-3.0 | Advanced ILD |
| High-k $\text{HfO}_2$ | $\text{HfO}_2$ | ALD | 20-25 | Gate dielectric |

Conductors

| Material | Formula | Method | Resistivity ($\mu\Omega\cdot\text{cm}$) | Application |
|----------|---------|--------|----------------------------------------|-------------|
| Polysilicon | $\text{Si}$ | LPCVD | $500-1000$ (doped) | Gates |
| Tungsten | $\text{W}$ | CVD | $8-15$ | Contacts, vias |
| TiN | $\text{TiN}$ | ALD, CVD | $100-250$ | Barrier |
| TaN | $\text{TaN}$ | ALD | $200-400$ | Barrier |

Dielectric Constant Trend

For interconnect RC delay:

$$
\tau_{RC} = R \cdot C \propto \rho \cdot \kappa
$$

Scaling requirement:

$$
\kappa_{target} < 2.5 \text{ for } \leq 7\text{nm nodes}
$$



Critical Applications

Front-End-of-Line (FEOL)

- Gate Stack
  - High-k dielectric: ALD $\text{HfO}_2$ ($t \approx 1-2 \text{ nm}$)
  - Equivalent Oxide Thickness: $EOT = t_{high-k} \cdot \frac{\kappa_{SiO_2}}{\kappa_{high-k}}$
  
- Spacers
  - $\text{Si}_3\text{N}_4$ or SiCO
  - Critical dimension: $5-20 \text{ nm}$

- STI Fill
  - HDP-CVD $\text{SiO}_2$
  - Aspect ratio: $8:1$ to $12:1$

Back-End-of-Line (BEOL)

- Interlayer Dielectric
  - PECVD low-k ($\kappa \approx 2.5-3.0$)
  - Thickness: $100-300 \text{ nm}$

- Barrier/Liner
  - ALD TaN + Ta ($2-5 \text{ nm}$ total)
  - Conformality requirement: $>95\%$

- Tungsten Plug
  - CVD-W fill
  - Contact resistance: $<10^{-8} \Omega\cdot\text{cm}^2$



Engineering Challenges

Step Coverage Analysis

Definition:

$$
\text{Step Coverage (\%)} = \frac{t_{bottom}}{t_{field}} \times 100
$$

$$
\text{Sidewall Coverage (\%)} = \frac{t_{sidewall}}{t_{field}} \times 100
$$

By CVD Method:

| Method | Step Coverage | Max AR |
|--------|---------------|--------|
| APCVD | $< 50\%$ | $< 1:1$ |
| LPCVD | $> 90\%$ | $\sim 5:1$ |
| PECVD | $60-80\%$ | $\sim 3:1$ |
| HDP-CVD | $> 90\%$ (with fill) | $\sim 10:1$ |
| ALD | $> 99\%$ | $> 100:1$ |

Film Stress Engineering

Stoney's Equation:

$$
\sigma_f = \frac{E_s \cdot t_s^2}{6(1-\nu_s) \cdot t_f \cdot R}
$$

Where:
- $\sigma_f$ = Film stress
- $E_s$ = Substrate Young's modulus
- $t_s$ = Substrate thickness
- $t_f$ = Film thickness
- $R$ = Radius of curvature
- $\nu_s$ = Substrate Poisson's ratio

Stress Ranges:

| Film | Stress Type | Magnitude |
|------|-------------|-----------|
| LPCVD $\text{Si}_3\text{N}_4$ | Tensile | $+1.0 \text{ GPa}$ |
| PECVD $\text{Si}_3\text{N}_4$ | Compressive to Tensile | $-0.5$ to $+0.5 \text{ GPa}$ |
| HDP $\text{SiO}_2$ | Compressive | $-0.2 \text{ GPa}$ |

Uniformity Specifications

Within-Wafer Non-Uniformity:

$$
\text{WIW NU (\%)} = \frac{t_{max} - t_{min}}{2 \cdot t_{avg}} \times 100
$$

Or using standard deviation:

$$
\text{WIW NU (\%)} = \frac{\sigma}{\bar{t}} \times 100
$$

Specification targets:

- Critical films: $< 1\%$
- Non-critical films: $< 3\%$



Equipment Landscape

Major Suppliers

| Vendor | Key Products | Specialty |
|--------|--------------|-----------|
| Applied Materials | Producer, Centura | PECVD, HDP-CVD |
| Lam Research | ALTUS, VECTOR | Tungsten CVD, ALD |
| Tokyo Electron | Triase, TELINDY | PECVD, batch LPCVD |
| ASM International | Pulsar, Dragon | ALD |
| Kokusai Electric | VERTEX | Batch LPCVD |

Chamber Design Equations

Showerhead Gas Distribution:

$$
\Delta P = \frac{8\mu L Q}{\pi r^4}
$$

(Hagen-Poiseuille for each hole)

Residence Time:

$$
\tau = \frac{V \cdot P}{Q \cdot P_{std}}
$$

Where:
- $V$ = Chamber volume
- $Q$ = Gas flow rate (sccm)
- $P_{std}$ = Standard pressure



Evolution and Trends

Technology Scaling Impact

Moore's Law Scaling:

$$
\text{Feature Size} \propto \frac{1}{2^{n/2}}
$$

Where $n$ = number of nodes since reference

CVD Thickness Scaling:

| Node | Gate Oxide EOT | Spacer Width | Barrier Thickness |
|------|----------------|--------------|-------------------|
| $45 \text{ nm}$ | $1.2 \text{ nm}$ | $25 \text{ nm}$ | $8 \text{ nm}$ |
| $22 \text{ nm}$ | $0.9 \text{ nm}$ | $12 \text{ nm}$ | $4 \text{ nm}$ |
| $7 \text{ nm}$ | $0.7 \text{ nm}$ | $6 \text{ nm}$ | $2 \text{ nm}$ |
| $3 \text{ nm}$ | $0.5 \text{ nm}$ | $4 \text{ nm}$ | $1.5 \text{ nm}$ |

Advanced Techniques

- Area-Selective Deposition (ASD)
  - Deposit only on specific surfaces
  - Reduces patterning steps

- Spatial ALD
  - Substrate moves through separated precursor zones
  - Higher throughput than temporal ALD

- Low-Temperature ALD
  - $T < 150°C$ for advanced packaging
  - Enables 3D integration

- Plasma-Enhanced ALD (PEALD)
  - Better film quality at lower temperatures
  - Enables new materials

3D NAND Specific Requirements

For 200+ layer 3D NAND:

$$
AR > 60:1
$$

Required CVD/ALD capabilities:

- Conformal poly-Si channel: $< 5\%$ variation
- ONO stack uniformity: $< 2\%$
- Tungsten word line fill: void-free at $AR > 50:1$
- High-k blocking oxide: $> 99\%$ conformality



CVD Variants Comparison

| Property | APCVD | LPCVD | PECVD | HDP-CVD | ALD |
|----------|-------|-------|-------|---------|-----|
| Pressure | $760 \text{ Torr}$ | $0.1-10 \text{ Torr}$ | $1-10 \text{ Torr}$ | $\text{mTorr}$ | $0.1-10 \text{ Torr}$ |
| Temp (°C) | $400-500$ | $400-900$ | $200-400$ | $300-400$ | $150-400$ |
| Conformality | Poor | Excellent | Good | Good + fill | Perfect |
| Throughput | High | Medium | Medium | Medium | Low |
| Film Quality | Low | High | Medium | High | Highest |