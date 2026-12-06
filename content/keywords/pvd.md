Physical Vapor Deposition (PVD)



Fundamental Principle

PVD transfers material from a solid source to a substrate in a vacuum environment through physical means — no chemical reactions occur during transport.

$$
\text{Target (solid)} \xrightarrow{\text{ion bombardment}} \text{Vapor (atoms)} \xrightarrow{\text{transport}} \text{Thin Film (solid)}
$$

Characteristics

- Vacuum environment: Typically $10^{-3}$ to $10^{-8}$ Torr
- Line-of-sight deposition: Atoms travel in straight paths
- Physical process: No chemical reactions during transport phase
- High purity: No precursor decomposition byproducts



Primary PVD Techniques

Sputtering (Dominant Method)

Basic Mechanism

1. Argon gas is introduced into vacuum chamber
2. Plasma is ignited by applying voltage
3. $\text{Ar}^+$ ions accelerate toward negatively charged target
4. Ion bombardment ejects target atoms
5. Sputtered atoms deposit on wafer

$$
\text{Ar} + e^- \rightarrow \text{Ar}^+ + 2e^- \quad \text{(ionization)}
$$

$$
\text{Ar}^+ + \text{Target} \rightarrow \text{Ar} + \text{Target atoms (ejected)}
$$

Sputtering Variants

| Variant | Mechanism | Applications |
|---------|-----------|--------------|
| DC Magnetron | Direct current, magnetic confinement | Conductive metals (Cu, Al, Ta, Ti) |
| RF Magnetron | Radio frequency ($13.56 \text{ MHz}$) | Insulating materials |
| Reactive | Add reactive gas ($\text{N}_2$, $\text{O}_2$) | Compounds (TiN, TaN, $\text{Al}_2\text{O}_3$) |
| Ionized PVD (iPVD) | Secondary plasma ionizes atoms | High aspect ratio features |

Reactive Sputtering Chemistry

For titanium nitride (TiN) formation:

$$
\text{Ti (target)} + \frac{1}{2}\text{N}_2 \text{ (gas)} \rightarrow \text{TiN (film)}
$$

For tantalum nitride (TaN) formation:

$$
\text{Ta (target)} + \frac{1}{2}\text{N}_2 \text{ (gas)} \rightarrow \text{TaN (film)}
$$

Evaporation

Types

- E-beam evaporation: Electron beam vaporizes source
  - Beam power: $P = V \cdot I$ (typically 3-10 kW)
- Thermal evaporation: Resistive heating
  - Temperature required: $T > T_{\text{vaporization}}$

Vapor Pressure Relationship

The evaporation rate depends on vapor pressure, described by the Clausius-Clapeyron equation:

$$
\ln\left(\frac{P_2}{P_1}\right) = \frac{\Delta H_{\text{vap}}}{R}\left(\frac{1}{T_1} - \frac{1}{T_2}\right)
$$

Where:
- $P$ = vapor pressure
- $\Delta H_{\text{vap}}$ = enthalpy of vaporization
- $R$ = gas constant (8.314 J/(mol·K))
- $T$ = temperature (K)



Key Applications

Copper Interconnect Stack (Dual Damascene)


┌─────────────────────────────────┐
│      Copper Fill (ECP)          │
├─────────────────────────────────┤
│    Cu Seed Layer (~50 nm)       │  ← PVD
├─────────────────────────────────┤
│    Ta Liner (~5-10 nm)          │  ← PVD
├─────────────────────────────────┤
│    TaN Barrier (~5-10 nm)       │  ← PVD
├─────────────────────────────────┤
│      Low-k Dielectric           │
└─────────────────────────────────┘


Layer Functions

- TaN Barrier
  - Prevents Cu diffusion into dielectric
  - Cu diffusion coefficient in $\text{SiO}_2$: $D \approx 10^{-15} \text{ cm}^2/\text{s}$ at 400°C
  - TaN provides $D < 10^{-20} \text{ cm}^2/\text{s}$

- Ta Liner
  - Promotes Cu $\langle 111 \rangle$ texture
  - Enhances adhesion
  - Enables Cu reflow at elevated temperatures

- Cu Seed
  - Enables uniform electrochemical plating
  - Provides nucleation sites for ECP
  - Thickness: $t_{\text{seed}} \approx 20-100 \text{ nm}$

Silicide Formation

Common Silicides

| Metal | Silicide | Formation Temp | Resistivity ($\mu\Omega\cdot\text{cm}$) |
|-------|----------|----------------|----------------------------------------|
| Ti | $\text{TiSi}_2$ (C54) | 700-900°C | 13-20 |
| Co | $\text{CoSi}_2$ | 600-700°C | 15-20 |
| Ni | NiSi | 400-600°C | 10-15 |

Silicide Reaction

$$
\text{M (metal)} + x\text{Si} \xrightarrow{\Delta T} \text{MSi}_x
$$

Silicon consumption per unit metal thickness:

$$
t_{\text{Si consumed}} = t_{\text{metal}} \times \frac{\rho_{\text{metal}}}{\rho_{\text{Si}}} \times \frac{x \cdot M_{\text{Si}}}{M_{\text{metal}}}
$$



Step Coverage Challenge

The Problem

PVD is inherently line-of-sight. Step coverage (SC) is defined as:

$$
\text{SC} = \frac{t_{\text{bottom}}}{t_{\text{field}}} \times 100\%
$$

Where:
- $t_{\text{bottom}}$ = film thickness at feature bottom
- $t_{\text{field}}$ = film thickness on flat surface

Aspect Ratio Definition

$$
\text{AR} = \frac{\text{Depth}}{\text{Width}} = \frac{d}{w}
$$

For conventional PVD, step coverage degrades rapidly:

$$
\text{SC} \approx \frac{1}{1 + \text{AR}} \times 100\% \quad \text{(rough approximation)}
$$

Solutions

Ionized PVD (iPVD)

- Sputtered atoms pass through secondary plasma
- Ionization fraction: $\alpha = \frac{n_{\text{ions}}}{n_{\text{ions}} + n_{\text{neutrals}}}$
- Typical ionization: $\alpha = 30-80\%$

Ion directionality with substrate bias $V_{\text{bias}}$:

$$
E_{\text{ion}} = e \cdot |V_{\text{bias}}| + E_{\text{plasma}}
$$

$$
\theta_{\text{max}} = \arctan\left(\sqrt{\frac{k_B T_i}{e \cdot |V_{\text{bias}}|}}\right)
$$

Where:
- $E_{\text{ion}}$ = ion energy
- $T_i$ = ion temperature
- $\theta_{\text{max}}$ = maximum angle from normal

Re-sputtering

Net deposition rate with re-sputtering:

$$
R_{\text{net}} = R_{\text{dep}} - R_{\text{etch}}
$$

$$
R_{\text{etch}} = Y \cdot \Gamma_{\text{ion}}
$$

Where:
- $Y$ = sputter yield
- $\Gamma_{\text{ion}}$ = ion flux to substrate



Critical Process Parameters

Parameter Ranges

| Parameter | Symbol | Typical Range | Unit |
|-----------|--------|---------------|------|
| Chamber pressure | $P$ | 1-10 | mTorr |
| Target power | $W$ | 1-40 | kW |
| Power density | $P_d$ | 1-50 | $\text{W/cm}^2$ |
| Substrate bias | $V_b$ | 0 to -500 | V |
| Ar flow rate | $Q_{\text{Ar}}$ | 10-100 | sccm |
| Substrate temperature | $T_s$ | RT-400 | °C |
| Target-substrate distance | $d_{ts}$ | 50-150 | mm |

Deposition Rate

Deposition rate depends on power:

$$
R_{\text{dep}} = k \cdot \frac{W}{A_t} \cdot Y(\theta, E) \cdot \frac{1}{d_{ts}^2}
$$

Where:
- $k$ = system-dependent constant
- $W$ = power
- $A_t$ = target area
- $Y$ = sputter yield
- $d_{ts}$ = target-to-substrate distance

Mean Free Path

$$
\lambda = \frac{k_B T}{\sqrt{2} \pi d^2 P}
$$

Where:
- $\lambda$ = mean free path
- $k_B$ = Boltzmann constant ($1.38 \times 10^{-23} \text{ J/K}$)
- $T$ = temperature (K)
- $d$ = molecular diameter (~3.7 Å for Ar)
- $P$ = pressure

At 5 mTorr and 300K:


$$
\lambda \approx \frac{(1.38 \times 10^{-23})(300)}{\sqrt{2} \pi (3.7 \times 10^{-10})^2 (0.67)} \approx 1 \text{ cm}
$$



Film Properties

Thornton Structure Zone Model

Film microstructure depends on:
- $T^* = T_s / T_m$ (homologous temperature)
- Argon pressure

| Zone | $T^*$ Range | Microstructure | Characteristics |
|------|-------------|----------------|-----------------|
| Zone 1 | $< 0.1$ | Columnar, porous | High resistivity, tensile stress |
| Zone T | $0.1-0.3$ | Fibrous, dense | Transition zone |
| Zone 2 | $0.3-0.5$ | Columnar, faceted | Smooth surfaces |
| Zone 3 | $> 0.5$ | Equiaxed, recrystallized | Bulk-like properties |

Film Stress

Total stress in thin film:

$$
\sigma_{\text{total}} = \sigma_{\text{intrinsic}} + \sigma_{\text{thermal}}
$$

Thermal stress:

$$
\sigma_{\text{thermal}} = \frac{E_f}{1-\nu_f}(\alpha_s - \alpha_f)(T_{\text{dep}} - T_{\text{room}})
$$

Where:
- $E_f$ = film Young's modulus
- $\nu_f$ = film Poisson's ratio
- $\alpha_s$, $\alpha_f$ = thermal expansion coefficients of substrate and film

Stoney's Equation for stress measurement:

$$
\sigma_f = \frac{E_s t_s^2}{6(1-\nu_s) t_f} \left(\frac{1}{R} - \frac{1}{R_0}\right)
$$

Where:
- $R$, $R_0$ = wafer radius of curvature after and before deposition
- $t_s$, $t_f$ = substrate and film thickness

Resistivity

Thin film resistivity (Fuchs-Sondheimer model):

$$
\frac{\rho_f}{\rho_0} = 1 + \frac{3}{8}\frac{\lambda_0}{t}(1-p)
$$

Where:
- $\rho_f$ = film resistivity
- $\rho_0$ = bulk resistivity
- $\lambda_0$ = bulk mean free path
- $t$ = film thickness
- $p$ = specularity parameter (0-1)

Mayadas-Shatzkes model for grain boundary scattering:

$$
\frac{\rho_f}{\rho_0} = \left[1 - \frac{3}{2}\alpha + 3\alpha^2 - 3\alpha^3 \ln\left(1+\frac{1}{\alpha}\right)\right]^{-1}
$$

Where:

$$
\alpha = \frac{\lambda_0}{g} \cdot \frac{R}{1-R}
$$

- $g$ = grain size
- $R$ = grain boundary reflection coefficient



Equipment Architecture

Cluster Tool Configuration


              ┌───────────────┐
              │ Process       │
              │ Chamber 1     │
              │ (TaN)         │
              └───────┬───────┘
                      │
┌───────────┐         │         ┌───────────┐
│ Process   ├─────────┼─────────┤ Process   │
│ Chamber 2 │         │         │ Chamber 3 │
│ (Ta)      │         │         │ (Cu Seed) │
└───────────┘         │         └───────────┘
                      │
              ┌───────┴───────┐
              │   Transfer    │
              │   Chamber     │
              │  (Vacuum:     │
              │  ~10⁻⁸ Torr)  │
              └───────┬───────┘
                      │
         ┌────────────┼────────────┐
         │            │            │
    ┌────┴────┐  ┌────┴────┐  ┌────┴────┐
    │Degas/   │  │  Load   │  │ Cooling │
    │Preclean │  │  Locks  │  │ Station │
    └─────────┘  └─────────┘  └─────────┘


Magnetron Configuration

Planar Magnetron magnetic field:

$$
\vec{F} = q(\vec{E} + \vec{v} \times \vec{B})
$$

Electron drift velocity (Hall drift):

$$
\vec{v}_d = \frac{\vec{E} \times \vec{B}}{B^2}
$$

Larmor radius:

$$
r_L = \frac{m_e v_\perp}{eB}
$$

Where:
- $m_e$ = electron mass ($9.11 \times 10^{-31}$ kg)
- $v_\perp$ = perpendicular velocity component
- $B$ = magnetic field strength (~200-500 Gauss)



Physics of Sputtering

Sputter Yield

Sigmund's formula for sputter yield at normal incidence:

$$
Y(E) = \frac{0.042 \cdot \alpha \cdot S_n(E)}{U_0}
$$

Where:
- $\alpha$ = mass-dependent parameter (~0.2-0.4)
- $S_n(E)$ = nuclear stopping cross-section
- $U_0$ = surface binding energy (eV)

Typical Sputter Yields (Ar⁺ at 500 eV)

| Target | $U_0$ (eV) | Yield (atoms/ion) |
|--------|------------|-------------------|
| Cu | 3.5 | 2.3 |
| Al | 3.4 | 1.0 |
| Ta | 8.1 | 0.6 |
| Ti | 4.9 | 0.5 |
| W | 8.7 | 0.6 |

Angular Dependence

Yield increases with angle of incidence:

$$
Y(\theta) = \frac{Y(0)}{\cos^f(\theta)}
$$

Where $f \approx 1-2$ depending on material.

Maximum yield typically occurs at $\theta \approx 60-70°$.

Energy Distribution

Thompson distribution for sputtered atom energies:

$$
f(E) \propto \frac{E}{(E + U_0)^3}
$$

Mean energy:

$$
\langle E \rangle = \frac{U_0}{2} \cdot \frac{\ln(E_{\max}/U_0)}{1 - U_0/E_{\max}}
$$

Typically $\langle E \rangle \approx 5-20$ eV for sputtered atoms.



Advanced Node Challenges

Scaling Issues

Barrier Thickness Budget

Total available space for barrier + liner:

$$
t_{\text{available}} = \frac{w_{\text{trench}}}{2} - t_{\text{Cu,min}}
$$

At advanced nodes:
- 7nm node: $w \approx 20$ nm → $t_{\text{barrier}} < 3$ nm
- 3nm node: $w \approx 12$ nm → $t_{\text{barrier}} < 2$ nm

Resistivity Scaling

Line resistance:

$$
R = \rho \cdot \frac{L}{A} = \rho \cdot \frac{L}{w \cdot h}
$$

As $w$ decreases:
1. $\rho$ increases (size effects)
2. $A$ decreases (less volume)
3. $R$ increases dramatically

Copper resistivity vs. linewidth:

$$
\rho_{\text{Cu}}(w) \approx \rho_0 \left(1 + \frac{\lambda_0}{w}\right)
$$

Where $\lambda_0 \approx 39$ nm for Cu at room temperature.

Alternative Materials

| Material | Bulk $\rho$ ($\mu\Omega\cdot$cm) | $\lambda_0$ (nm) | Advantage |
|----------|----------------------------------|------------------|-----------|
| Cu | 1.7 | 39 | Current standard |
| Co | 6.2 | 12 | Better gap fill |
| Ru | 7.1 | 6.7 | Can be barrier-less |
| Mo | 5.3 | 14 | Good thermal stability |

Figure of Merit for narrow lines:

$$
\text{FoM} = \rho_0 \cdot \lambda_0
$$

| Metal | FoM ($\mu\Omega\cdot\text{cm}\cdot\text{nm}$) |
|-------|----------------------------------------------|
| Cu | 66 |
| Co | 74 |
| Ru | 48 |
| Mo | 74 |



Process Comparison

PVD vs. CVD vs. ALD

| Property | PVD | CVD | ALD |
|----------|-----|-----|-----|
| Step coverage | Poor (10-30%) | Good (50-80%) | Excellent (>95%) |
| Conformality | Low | Moderate | Near 100% |
| Deposition rate | 1-10 nm/s | 0.1-10 nm/s | 0.01-0.1 nm/cycle |
| Temperature | RT-400°C | 200-800°C | 100-400°C |
| Film purity | Very high | Good | Very high |
| Thickness control | ±5% | ±5% | ±1% (atomic) |

Deposition Rate Comparison

$$
R_{\text{PVD}} \approx 0.1-1 \text{ nm/s}
$$

$$
R_{\text{CVD}} \approx 0.1-10 \text{ nm/s}
$$

$$
R_{\text{ALD}} = \text{GPC} \times \text{cycle rate} \approx 0.1 \text{ nm/cycle} \times 1 \text{ cycle/s}
$$

Where GPC = growth per cycle.



Process Integration

Full Cu Dual Damascene Flow

1. Pattern trench/via in low-k dielectric ($k < 3.0$)
2. Pre-clean: Ar sputter etch
   - Remove: native oxide, etch residues
   - Typical: 50-100 Å equivalent oxide removal
3. PVD TaN barrier: 2-5 nm
   - iPVD with substrate bias
   - Bottom coverage requirement: >50%
4. PVD Ta liner: 2-5 nm
   - Promotes Cu (111) texture
5. PVD Cu seed: 20-50 nm
   - Continuous, void-free
6. ECP Cu fill: Electrochemical plating
   - Bottom-up fill
7. Anneal: 100-400°C
   - Grain growth: $\langle d \rangle \propto t^{0.5}$
8. CMP: Chemical mechanical polishing
   - Preston equation: $R = k_p \cdot P \cdot V$

Thermal Budget Considerations

Maximum allowable thermal budget:

$$
\text{TB} = \int_0^{t_{\text{process}}} D(T(t')) \, dt'
$$

Where $D(T)$ is diffusion coefficient:

$$
D = D_0 \exp\left(-\frac{E_a}{k_B T}\right)
$$

For Cu in low-k:
- $D_0 \approx 10^{-3}$ cm²/s
- $E_a \approx 1.0$ eV



Reference Equations

Fundamental Relations

$$
\boxed{\text{Sputter Yield: } Y = \frac{0.042 \cdot \alpha \cdot S_n(E)}{U_0}}
$$

$$
\boxed{\text{Mean Free Path: } \lambda = \frac{k_B T}{\sqrt{2} \pi d^2 P}}
$$

$$
\boxed{\text{Step Coverage: } \text{SC} = \frac{t_{\text{bottom}}}{t_{\text{field}}} \times 100\%}
$$

$$
\boxed{\text{Film Stress: } \sigma = \frac{E_s t_s^2}{6(1-\nu_s) t_f} \cdot \Delta\left(\frac{1}{R}\right)}
$$

$$
\boxed{\text{Resistivity (thin film): } \frac{\rho_f}{\rho_0} = 1 + \frac{3\lambda_0}{8t}(1-p)}
$$