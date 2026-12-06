Epitaxy (from Greek: *ἐπί* "epi" = upon, *τάξις* "taxis" = arrangement) is the controlled growth of a crystalline overlayer on a crystalline substrate where the deposited film inherits the crystal structure and orientation of the underlying material.

Significance

- Enables atomic-level control of material composition
- Produces single-crystal films (unlike CVD/PVD polycrystalline films)
- Essential for strain engineering in modern transistors
- Allows sharp doping profiles (box-shaped vs. Gaussian)



Fundamental Concepts

Types of Epitaxy

- Homoepitaxy: Same material on same substrate
  - Example: Si on Si
  - Lattice mismatch: $\Delta a / a = 0$
  
- Heteroepitaxy: Different material on substrate
  - Example: $\text{Si}_{1-x}\text{Ge}_x$ on Si
  - Lattice mismatch: $\frac{\Delta a}{a} = \frac{a_{\text{film}} - a_{\text{substrate}}}{a_{\text{substrate}}}$

Lattice Parameters

| Material | Lattice Constant ($\text{\AA}$) | Crystal Structure |
|----------|-------------------------------|-------------------|
| Si       | $5.431$                       | Diamond cubic     |
| Ge       | $5.658$                       | Diamond cubic     |
| GaAs     | $5.653$                       | Zinc blende       |
| GaN      | $3.189$ (a), $5.185$ (c)      | Wurtzite          |

Lattice Mismatch Formula

$$
f = \frac{a_{\text{substrate}} - a_{\text{film}}}{a_{\text{film}}} \times 100\%
$$

For $\text{Si}_{1-x}\text{Ge}_x$ alloys (Vegard's Law):

$$
a_{\text{SiGe}} = (1-x) \cdot a_{\text{Si}} + x \cdot a_{\text{Ge}} = 5.431 + 0.227x \quad (\text{\AA})
$$

Critical Thickness

The Matthews-Blakeslee critical thickness $h_c$ determines when misfit dislocations form:

$$
h_c = \frac{b}{8\pi f} \cdot \frac{1 - \nu \cos^2\alpha}{(1+\nu)\cos\lambda} \left[ \ln\left(\frac{h_c}{b}\right) + 1 \right]
$$

Where:
- $b$ = Burgers vector magnitude
- $f$ = lattice mismatch
- $\nu$ = Poisson's ratio
- $\alpha$ = angle between dislocation line and Burgers vector
- $\lambda$ = angle between slip direction and film plane

Simplified approximation:

$$
h_c \approx \frac{b}{2f}
$$



Epitaxial Deposition Methods

Chemical Vapor Deposition (CVD) Epitaxy

The dominant technique for silicon semiconductor manufacturing.

Silicon Precursors

| Precursor | Formula | Temperature Range | Notes |
|-----------|---------|-------------------|-------|
| Silane | $\text{SiH}_4$ | $550-750°\text{C}$ | Low temp, pyrophoric |
| Dichlorosilane (DCS) | $\text{SiH}_2\text{Cl}_2$ | $750-950°\text{C}$ | Common choice |
| Trichlorosilane (TCS) | $\text{SiHCl}_3$ | $950-1100°\text{C}$ | High quality |
| Silicon tetrachloride | $\text{SiCl}_4$ | $1100-1250°\text{C}$ | Traditional |

Decomposition Reactions

Silane pyrolysis:
$$
\text{SiH}_4 \xrightarrow{\Delta} \text{Si}_{(s)} + 2\text{H}_2
$$

Dichlorosilane decomposition:
$$
\text{SiH}_2\text{Cl}_2 \xrightarrow{\Delta} \text{Si}_{(s)} + 2\text{HCl}
$$

Hydrogen reduction (TCS/STC):
$$
\text{SiHCl}_3 + \text{H}_2 \rightleftharpoons \text{Si}_{(s)} + 3\text{HCl}
$$

$$
\text{SiCl}_4 + 2\text{H}_2 \rightleftharpoons \text{Si}_{(s)} + 4\text{HCl}
$$

Dopant Sources

- N-type doping:
  - Phosphine: $\text{PH}_3 \rightarrow \text{P} + \frac{3}{2}\text{H}_2$
  - Arsine: $\text{AsH}_3 \rightarrow \text{As} + \frac{3}{2}\text{H}_2$

- P-type doping:
  - Diborane: $\text{B}_2\text{H}_6 \rightarrow 2\text{B} + 3\text{H}_2$

Molecular Beam Epitaxy (MBE)

Ultra-high vacuum deposition technique.

Operating Conditions

- Pressure: $10^{-10}$ to $10^{-11}$ Torr
- Growth rate: $\sim 1$ monolayer/second ($\approx 1 \, \mu\text{m/hr}$)
- Mean free path: $\lambda > 10^4$ cm (molecular beam regime)

Mean Free Path

$$
\lambda = \frac{k_B T}{\sqrt{2} \pi d^2 P}
$$

Where:
- $k_B = 1.38 \times 10^{-23} \, \text{J/K}$ (Boltzmann constant)
- $T$ = temperature (K)
- $d$ = molecular diameter (m)
- $P$ = pressure (Pa)

Flux from Effusion Cell

The molecular flux $J$ from a Knudsen cell:

$$
J = \frac{P A_e}{\sqrt{2\pi m k_B T}}
$$

Where:
- $P$ = equilibrium vapor pressure
- $A_e$ = effusion cell orifice area
- $m$ = molecular mass

Metal-Organic CVD (MOCVD)

Primary technique for III-V and III-N compound semiconductors.

Common Precursors

| Group | Precursor | Formula | Vapor Pressure |
|-------|-----------|---------|----------------|
| III   | Trimethylgallium (TMGa) | $\text{Ga(CH}_3\text{)}_3$ | $\log P = 8.07 - 1703/T$ |
| III   | Trimethylaluminum (TMAl) | $\text{Al(CH}_3\text{)}_3$ | $\log P = 8.22 - 2134/T$ |
| III   | Trimethylindium (TMIn) | $\text{In(CH}_3\text{)}_3$ | $\log P = 10.52 - 3014/T$ |
| V     | Ammonia | $\text{NH}_3$ | -- |
| V     | Arsine | $\text{AsH}_3$ | -- |

GaN Growth Reaction

$$
\text{Ga(CH}_3\text{)}_3 + \text{NH}_3 \xrightarrow{\Delta} \text{GaN} + 3\text{CH}_4
$$



Process Chemistry and Kinetics

Growth Rate Regimes

The epitaxial growth rate follows an Arrhenius relationship:

$$
R = R_0 \exp\left(-\frac{E_a}{k_B T}\right)
$$

Where:
- $R$ = growth rate
- $R_0$ = pre-exponential factor
- $E_a$ = activation energy
- $T$ = absolute temperature

Three Kinetic Regimes

1. Surface reaction-limited (low T):
   $$
   R \propto \exp\left(-\frac{E_a}{k_B T}\right)
   $$
   - Strong temperature dependence
   - $E_a \approx 1.5-2.0$ eV for Si from $\text{SiH}_4$

2. Mass transport-limited (high T):
   $$
   R \propto \frac{D \cdot C_s}{\delta}
   $$
   - $D$ = gas diffusivity
   - $C_s$ = surface concentration
   - $\delta$ = boundary layer thickness
   - Weak temperature dependence

3. Desorption-limited (very high T):
   $$
   R \propto \exp\left(-\frac{E_{\text{des}}}{k_B T}\right)
   $$
   - Rate decreases with temperature
   - Etching can dominate

Gas Phase Transport

Boundary layer thickness:

$$
\delta = \sqrt{\frac{\nu L}{v}}
$$

Where:
- $\nu$ = kinematic viscosity
- $L$ = characteristic length
- $v$ = gas velocity

Reynolds number (laminar vs. turbulent flow):

$$
Re = \frac{\rho v L}{\mu} = \frac{v L}{\nu}
$$

Laminar flow: $Re < 2000$

Dopant Incorporation

Segregation coefficient:

$$
k = \frac{C_{\text{solid}}}{C_{\text{gas}}}
$$

Dopant profile with growth:

$$
C(z) = C_0 \cdot k \cdot \exp\left(-\frac{k \cdot z}{\delta_s}\right)
$$

Where $\delta_s$ is the segregation length.



Equipment and Reactor Design

Reactor Configurations

- Horizontal flow reactor:
  - Gas flows parallel to wafer surface
  - Prone to depletion effects: $R(x) = R_0 \exp(-x/\lambda_d)$
  
- Vertical (pancake) reactor:
  - Gas flows perpendicular to rotating susceptor
  - Better uniformity

- Single-wafer rotating disk:
  - Industry standard for advanced nodes
  - Rotation: $20-100$ RPM
  - Uniformity: $< 1\%$ within wafer

Temperature Control

Susceptor heat balance:

$$
Q_{\text{in}} = Q_{\text{radiation}} + Q_{\text{conduction}} + Q_{\text{convection}}
$$

$$
\sigma \epsilon (T_{\text{lamp}}^4 - T_{\text{susceptor}}^4) = k \nabla T + h(T_s - T_g)
$$

Where:
- $\sigma = 5.67 \times 10^{-8} \, \text{W/m}^2\text{K}^4$ (Stefan-Boltzmann)
- $\epsilon$ = emissivity
- $h$ = convective heat transfer coefficient

Gas Delivery

Mass flow controller equation:

$$
\dot{m} = C_d A \sqrt{2 \rho \Delta P}
$$

Partial pressure of dopant:

$$
P_{\text{dopant}} = P_{\text{total}} \times \frac{Q_{\text{dopant}}}{Q_{\text{total}}}
$$


Strain Engineering

Stress-Strain Relationships

Biaxial strain in epitaxial film:

$$
\varepsilon_{\parallel} = \frac{a_{\text{substrate}} - a_{\text{film, relaxed}}}{a_{\text{film, relaxed}}}
$$

Out-of-plane strain (Poisson effect):

$$
\varepsilon_{\perp} = -\frac{2\nu}{1-\nu} \varepsilon_{\parallel}
$$

For Si: $\nu \approx 0.28$

Biaxial stress:

$$
\sigma = \frac{E}{1-\nu} \varepsilon_{\parallel}
$$

Where $E$ is Young's modulus.

Mobility Enhancement

Hole mobility enhancement (compressive strain):

$$
\frac{\Delta \mu_p}{\mu_p} \approx 0.7 \times \varepsilon_{\parallel} \times 100\%
$$

For $\text{Si}_{0.7}\text{Ge}_{0.3}$ source/drain: $\varepsilon \approx 1.2\%$ → $\Delta \mu_p \approx 50-80\%$

Electron mobility enhancement (tensile strain):

$$
\frac{\Delta \mu_n}{\mu_n} \approx 0.5 \times \varepsilon_{\parallel} \times 100\%
$$

SiGe Source/Drain for pMOS

Ge content and strain:

| Ge fraction ($x$) | Lattice mismatch (%) | Compressive strain (%) |
|-------------------|----------------------|------------------------|
| $0.20$            | $0.84$               | $\sim 0.8$             |
| $0.30$            | $1.25$               | $\sim 1.2$             |
| $0.40$            | $1.67$               | $\sim 1.6$             |

Critical thickness for pseudomorphic SiGe:

$$
h_c (\text{nm}) \approx \frac{0.55}{x^{1.5}} \quad \text{(for } x < 0.5 \text{)}
$$



Selective Epitaxial Growth (SEG)

Selectivity Mechanism

For chlorine-containing precursors:

- On Si: $R_{\text{dep}} > R_{\text{etch}}$ → Net deposition
- On $\text{SiO}_2$: $R_{\text{dep}} < R_{\text{etch}}$ → Net etching (or no nucleation)

Selectivity condition:

$$
S = \frac{R_{\text{Si}}}{R_{\text{oxide}}} \rightarrow \infty
$$

Loading Effects

Pattern-dependent growth rate:

$$
R = R_0 \left(1 + \frac{A_{\text{exposed}}}{A_{\text{total}}}\right)^{-n}
$$

Where:
- $A_{\text{exposed}}$ = exposed Si area
- $A_{\text{total}}$ = total wafer area
- $n$ = loading effect exponent ($\sim 0.5-1.0$)

Faceting

Growth rate anisotropy:

$$
\frac{R_{(111)}}{R_{(100)}} \approx 0.3 - 0.5
$$

Facet angles:
- $\{111\}$ facet: $54.7°$ from (100) surface
- $\{311\}$ facet: $25.2°$ from (100) surface



Advanced Applications

Gate-All-Around (GAA) Nanosheet Transistors

Superlattice structure:

$$
\underbrace{\text{Si / SiGe / Si / SiGe / Si / SiGe / Si}}_{\text{alternating layers}}
$$

- Each layer: $t \approx 5-12$ nm
- Ge content in SiGe: $x = 0.25-0.35$
- Total stack: $3-5$ nanosheet periods

Nanosheet thickness requirement:

$$
\Delta t < 1 \, \text{\AA} \quad \text{(within wafer)}
$$

FinFET Source/Drain Epitaxy

Merged S/D epitaxy volume:

$$
V_{\text{epi}} = n_{\text{fins}} \times (W_{\text{fin}} \times H_{\text{fin}} + V_{\text{merged}})
$$

Where:
- $n_{\text{fins}}$ = number of fins
- $W_{\text{fin}}$ = fin width
- $H_{\text{fin}}$ = fin height exposed
- $V_{\text{merged}}$ = volume of merged epitaxy above fins

III-V Integration on Silicon

Threading dislocation density (TDD) reduction:

$$
\rho(h) = \rho_0 \exp\left(-\frac{h}{h_0}\right)
$$

Where:
- $\rho_0$ = initial TDD at interface
- $h$ = film thickness
- $h_0$ = characteristic decay length

Aspect ratio trapping (ART):

Trench aspect ratio for dislocation termination:

$$
AR = \frac{H}{W} > \frac{1}{\tan(54.7°)} \approx 0.71
$$



Quality Metrics and Characterization

Thickness Measurement

Spectroscopic ellipsometry:

$$
\rho = \frac{r_p}{r_s} = \tan(\Psi) \cdot e^{i\Delta}
$$

Where:
- $r_p$, $r_s$ = Fresnel reflection coefficients (p and s polarization)
- $\Psi$, $\Delta$ = ellipsometric angles

X-Ray Diffraction (XRD)

Bragg's Law:

$$
n\lambda = 2d_{hkl}\sin\theta
$$

Peak separation for SiGe on Si:

$$
\Delta\theta = -\frac{\Delta d}{d} \tan\theta_B
$$

Ge content from XRD:

$$
x_{\text{Ge}} = \frac{a_{\perp} - a_{\text{Si}}}{a_{\text{Ge}} - a_{\text{Si}}} \times \frac{1-\nu}{1+\nu}
$$

Secondary Ion Mass Spectrometry (SIMS)

Depth resolution:

$$
\Delta z = \sqrt{\Delta z_{\text{mixing}}^2 + \Delta z_{\text{roughness}}^2}
$$

Typical: $\Delta z \approx 2-5$ nm

Surface Roughness

RMS roughness (AFM):

$$
R_q = \sqrt{\frac{1}{N}\sum_{i=1}^{N}(z_i - \bar{z})^2}
$$

Target: $R_q < 0.2$ nm for device-quality epitaxy



Defects in Epitaxial Films

Stacking Faults

Stacking fault energy (SFE):

| Material | SFE (mJ/m²) |
|----------|-------------|
| Si       | $\sim 50$   |
| Ge       | $\sim 60$   |
| GaAs     | $\sim 45$   |

Threading Dislocations

Dislocation density from etch pit counting:

$$
D_d = \frac{N_{\text{pits}}}{A_{\text{area}}} \quad (\text{cm}^{-2})
$$

Strain energy per unit length:

$$
E_d = \frac{Gb^2}{4\pi(1-\nu)} \ln\left(\frac{R}{r_0}\right)
$$

Where:
- $G$ = shear modulus
- $b$ = Burgers vector
- $R$ = outer cutoff radius
- $r_0$ = dislocation core radius

Point Defects

Vacancy concentration (thermal equilibrium):

$$
C_v = N_0 \exp\left(-\frac{E_f^v}{k_B T}\right)
$$

Where:
- $N_0 \approx 5 \times 10^{22}$ cm⁻³ (atomic density of Si)
- $E_f^v \approx 3.6$ eV (vacancy formation energy in Si)



Equations

| Parameter | Equation | Units |
|-----------|----------|-------|
| Lattice mismatch | $f = \frac{a_s - a_f}{a_f}$ | % |
| Critical thickness | $h_c \approx \frac{b}{2f}$ | nm |
| Growth rate | $R = R_0 e^{-E_a/k_B T}$ | nm/min |
| Biaxial strain | $\varepsilon = \frac{a_s - a_f}{a_f}$ | % |
| Biaxial stress | $\sigma = \frac{E}{1-\nu}\varepsilon$ | GPa |
| SiGe lattice | $a = 5.431 + 0.227x$ | Å |