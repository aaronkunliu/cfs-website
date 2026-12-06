  Chemical Kinetics and Thermal Dynamics Mathematics:



 

  1. Fundamental Chemical Kinetics

  1.1 Basic Rate Equations

The general reaction rate follows the power law form:

$$
r = k \prod_i C_i^{n_i}
$$

 Where: 

- $r$ = reaction rate $[\text{mol} \cdot \text{m}^{-3} \cdot \text{s}^{-1}]$
- $k$ = rate constant (temperature dependent)
- $C_i$ = concentration of species $i$
- $n_i$ = reaction order with respect to species $i$

  1.2 Arrhenius Equation

Temperature dependence of the rate constant:

$$
k(T) = A \exp\left(-\frac{E_a}{RT}\right)
$$

 Parameters: 

- $A$ = pre-exponential factor (frequency factor) $[\text{s}^{-1}]$
- $E_a$ = activation energy $[\text{J} \cdot \text{mol}^{-1}]$
- $R$ = universal gas constant $= 8.314 \, \text{J} \cdot \text{mol}^{-1} \cdot \text{K}^{-1}$
- $T$ = absolute temperature $[\text{K}]$

  1.3 Transition State Theory (Eyring Equation)

More fundamental formulation:

$$
k = \frac{k_B T}{h} \exp\left(-\frac{\Delta G^\ddagger}{RT}\right)
$$

Expanded form:

$$
k = \frac{k_B T}{h} \exp\left(\frac{\Delta S^\ddagger}{R}\right) \exp\left(-\frac{\Delta H^\ddagger}{RT}\right)
$$

 Parameters: 

- $k_B$ = Boltzmann constant $= 1.381 \times 10^{-23} \, \text{J} \cdot \text{K}^{-1}$
- $h$ = Planck constant $= 6.626 \times 10^{-34} \, \text{J} \cdot \text{s}$
- $\Delta G^\ddagger$ = Gibbs free energy of activation
- $\Delta S^\ddagger$ = entropy of activation
- $\Delta H^\ddagger$ = enthalpy of activation

  1.4 Temperature Sensitivity

 Rule of thumb:  For typical semiconductor processes with $E_a \approx 0.5 - 2 \, \text{eV}$:

$$
\frac{k(T + 10)}{k(T)} \approx 2 - 3
$$

 

  2. Surface Reaction Kinetics (CVD, ALD, Epitaxy)

  2.1 Langmuir Adsorption Isotherm

 Single species adsorption: 

$$
\theta = \frac{KP}{1 + KP}
$$

 Where: 

- $\theta$ = fractional surface coverage $(0 \leq \theta \leq 1)$
- $K$ = equilibrium adsorption constant $[\text{Pa}^{-1}]$
- $P$ = partial pressure $[\text{Pa}]$

 Competitive multi-species adsorption: 

$$
\theta_i = \frac{K_i P_i}{1 + \sum_{j} K_j P_j}
$$

  2.2 Langmuir-Hinshelwood Mechanism

Both reactants adsorb before reacting on the surface:

$$
r = \frac{k K_A K_B P_A P_B}{(1 + K_A P_A + K_B P_B)^2}
$$

 Limiting cases: 

-  Low coverage  ($K_i P_i \ll 1$): $r \approx k K_A K_B P_A P_B$ (second order)
-  High coverage of A  ($K_A P_A \gg 1$): $r \approx \frac{k K_B P_B}{K_A P_A}$ (inhibition by A)

  2.3 Eley-Rideal Mechanism

One adsorbed species reacts with gas-phase species:

$$
r = \frac{k K_A P_A P_B}{1 + K_A P_A}
$$

  2.4 Sticking Coefficient

Probability of successful adsorption/reaction upon surface collision:

$$
S = S_0 \exp\left(-\frac{E_a}{k_B T}\right) \cdot f(\theta)
$$

 Common forms of $f(\theta)$: 

-  Langmuir:  $f(\theta) = 1 - \theta$
-  Precursor-mediated:  $f(\theta) = \frac{1 - \theta}{1 + K_p \theta}$

  2.5 Hertz-Knudsen Impingement Rate

Molecular flux to surface from gas phase:

$$
\Gamma = \frac{P}{\sqrt{2\pi m k_B T}}
$$

 Where: 

- $\Gamma$ = flux $[\text{molecules} \cdot \text{m}^{-2} \cdot \text{s}^{-1}]$
- $P$ = pressure $[\text{Pa}]$
- $m$ = molecular mass $[\text{kg}]$

 

  3. CVD: Coupled Transport and Reaction

  3.1 Series Resistance Model

Growth rate considering both transport and reaction:

$$
G = \frac{C_{bulk}}{\frac{1}{h_g} + \frac{1}{k_s}}
$$

 Where: 

- $G$ = growth rate $[\text{m} \cdot \text{s}^{-1}]$
- $C_{bulk}$ = bulk gas concentration
- $h_g$ = gas-phase mass transfer coefficient $[\text{m} \cdot \text{s}^{-1}]$
- $k_s$ = surface reaction rate constant $[\text{m} \cdot \text{s}^{-1}]$

  3.2 Limiting Regimes

 Reaction-limited  (low temperature, fast transport):

$$
G = k_s C_{surface} \propto \exp\left(-\frac{E_a}{RT}\right)
$$

- Strong temperature dependence
- Good uniformity across wafer

 Transport-limited  (high temperature, fast reaction):

$$
G = h_g C_{bulk} \propto T^{1/2}
$$

- Weak temperature dependence
- Controlled by flow patterns

  3.3 Thiele Modulus (Feature-Scale Transport)

For deposition in trenches and vias:

$$
\phi = L\sqrt{\frac{k_s}{D_{Kn}}}
$$

 Where: 

- $\phi$ = Thiele modulus (dimensionless)
- $L$ = feature depth $[\text{m}]$
- $D_{Kn}$ = Knudsen diffusion coefficient $[\text{m}^2 \cdot \text{s}^{-1}]$

 Step coverage approximation: 

$$
SC = \frac{t_{bottom}}{t_{field}} \approx \frac{1}{1 + \phi}
$$

  3.4 Knudsen Diffusion

In high aspect ratio features where mean free path $\lambda > d$ (feature width):

$$
D_{Kn} = \frac{d}{3}\sqrt{\frac{8 k_B T}{\pi m}}
$$

 

  4. The Deal-Grove Oxidation Model

  4.1 Differential Form

$$
\frac{dx_{ox}}{dt} = \frac{B}{2x_{ox} + A}
$$

  4.2 Integrated Form

$$
x_{ox}^2 + A x_{ox} = B(t + \tau)
$$

 Explicit solution: 

$$
x_{ox} = \frac{A}{2}\left[\sqrt{1 + \frac{4B(t + \tau)}{A^2}} - 1\right]
$$

 Where: 

- $x_{ox}$ = oxide thickness $[\mu\text{m}]$
- $t$ = oxidation time
- $\tau$ = time offset for initial oxide
- $A$ = linear rate parameter $[\mu\text{m}]$
- $B$ = parabolic rate parameter $[\mu\text{m}^2 / \text{time}]$

  4.3 Physical Meaning of Parameters

 Parabolic rate constant  (diffusion-limited):

$$
B = \frac{2 D_{O_2} C^*}{N_1}
$$

 Linear rate constant  (reaction-limited):

$$
\frac{B}{A} = \frac{k_s C^*}{N_1}
$$

 Where: 

- $D_{O_2}$ = diffusivity of oxidant in SiO$_2$
- $C^*$ = equilibrium oxidant concentration at surface
- $N_1 \approx 2.2 \times 10^{22} \, \text{cm}^{-3}$ = oxidant molecules per unit volume of SiO$_2$
- $k_s$ = surface reaction rate constant

  4.4 Limiting Cases

| Regime | Condition | Rate Law | Oxide Thickness |
|  --|   --|   -|     --|
|  Linear  | $x_{ox} \ll A$ (thin) | $\frac{dx}{dt} = \frac{B}{A}$ | $x_{ox} = \frac{B}{A} t$ |
|  Parabolic  | $x_{ox} \gg A$ (thick) | $\frac{dx}{dt} = \frac{B}{2x}$ | $x_{ox} = \sqrt{Bt}$ |

  4.5 Temperature Dependence

$$
B = B_0 \exp\left(-\frac{E_B}{k_B T}\right)
$$

$$
\frac{B}{A} = \left(\frac{B}{A}\right)_0 \exp\left(-\frac{E_{B/A}}{k_B T}\right)
$$

 Typical values for dry O$_2$ oxidation: 

- $E_B \approx 1.24 \, \text{eV}$
- $E_{B/A} \approx 2.0 \, \text{eV}$

 

  5. Diffusion in Solids

  5.1 Fick's First Law

Diffusive flux proportional to concentration gradient:

$$
J = -D \nabla C
$$

 In 1D: 

$$
J = -D \frac{\partial C}{\partial x}
$$

  5.2 Fick's Second Law

Time evolution of concentration:

$$
\frac{\partial C}{\partial t} = \nabla \cdot (D \nabla C)
$$

 For constant diffusivity: 

$$
\frac{\partial C}{\partial t} = D \nabla^2 C
$$

 1D form: 

$$
\frac{\partial C}{\partial t} = D \frac{\partial^2 C}{\partial x^2}
$$

  5.3 Analytical Solutions

 Constant surface concentration  (predeposition, infinite source):

$$
C(x,t) = C_s \cdot \text{erfc}\left(\frac{x}{2\sqrt{Dt}}\right)
$$

 Where: 

- $\text{erfc}(z) = 1 - \text{erf}(z) = 1 - \frac{2}{\sqrt{\pi}} \int_0^z e^{-u^2} du$

 Total dose deposited: 

$$
Q = \frac{2 C_s \sqrt{Dt}}{\sqrt{\pi}}
$$

 Gaussian distribution  (drive-in, fixed dose $Q$):

$$
C(x,t) = \frac{Q}{\sqrt{\pi D t}} \exp\left(-\frac{x^2}{4Dt}\right)
$$

  5.4 Junction Depth

From Gaussian profile, where $C(x_j) = C_B$ (background):

$$
x_j = 2\sqrt{Dt \cdot \ln\left(\frac{C_{peak}}{C_B}\right)}
$$

  5.5 Concentration-Dependent Diffusion

Real dopant diffusion involves multiple charge states:

$$
D_{eff} = D_i + D^- \frac{n}{n_i} + D^{=} \left(\frac{n}{n_i}\right)^2 + D^+ \frac{p}{n_i}
$$

 Where: 

- $D_i$ = intrinsic (neutral) diffusivity
- $D^-$, $D^{=}$, $D^+$ = diffusivities via charged defects
- $n$, $p$ = electron and hole concentrations
- $n_i$ = intrinsic carrier concentration

 Resulting nonlinear PDE: 

$$
\frac{\partial C}{\partial t} = \frac{\partial}{\partial x}\left[D(C) \frac{\partial C}{\partial x}\right]
$$

  5.6 Diffusivity Temperature Dependence

$$
D = D_0 \exp\left(-\frac{E_a}{k_B T}\right)
$$

 Typical values in silicon: 

| Dopant | $D_0$ (cm²/s) | $E_a$ (eV) |
|  --|     |    |
| B | 0.76 | 3.46 |
| P | 3.85 | 3.66 |
| As | 0.32 | 3.56 |
| Sb | 0.214 | 3.65 |

 

  6. Thermal Dynamics

  6.1 Heat Conduction Equation

 Fourier's Law: 

$$
\mathbf{q} = -k \nabla T
$$

 Energy conservation: 

$$
\rho c_p \frac{\partial T}{\partial t} = \nabla \cdot (k \nabla T) + \dot{Q}_{gen}
$$

 For constant thermal properties: 

$$
\frac{\partial T}{\partial t} = \alpha \nabla^2 T + \frac{\dot{Q}_{gen}}{\rho c_p}
$$

 Where: 

- $\mathbf{q}$ = heat flux $[\text{W} \cdot \text{m}^{-2}]$
- $k$ = thermal conductivity $[\text{W} \cdot \text{m}^{-1} \cdot \text{K}^{-1}]$
- $\rho$ = density $[\text{kg} \cdot \text{m}^{-3}]$
- $c_p$ = specific heat capacity $[\text{J} \cdot \text{kg}^{-1} \cdot \text{K}^{-1}]$
- $\alpha = \frac{k}{\rho c_p}$ = thermal diffusivity $[\text{m}^2 \cdot \text{s}^{-1}]$
- $\dot{Q}_{gen}$ = volumetric heat generation $[\text{W} \cdot \text{m}^{-3}]$

  6.2 Boundary Conditions

 Convective (Newton's cooling): 

$$
-k \frac{\partial T}{\partial n}\bigg|_{surface} = h(T_s - T_\infty)
$$

 Radiative (Stefan-Boltzmann): 

$$
-k \frac{\partial T}{\partial n}\bigg|_{surface} = \epsilon \sigma (T_s^4 - T_{surr}^4)
$$

 Combined (RTP conditions): 

$$
-k \frac{\partial T}{\partial n}\bigg|_{surface} = h(T_s - T_\infty) + \epsilon \sigma (T_s^4 - T_{surr}^4)
$$

 Where: 

- $h$ = convective heat transfer coefficient $[\text{W} \cdot \text{m}^{-2} \cdot \text{K}^{-1}]$
- $\epsilon$ = surface emissivity $(0 \leq \epsilon \leq 1)$
- $\sigma = 5.67 \times 10^{-8} \, \text{W} \cdot \text{m}^{-2} \cdot \text{K}^{-4}$ = Stefan-Boltzmann constant

  6.3 Biot Number

Determines validity of lumped capacitance model:

$$
Bi = \frac{h L_c}{k}
$$

 Where: 

- $L_c$ = characteristic length (typically volume/surface area)

 Interpretation: 

- $Bi < 0.1$: Lumped capacitance valid (uniform internal temperature)
- $Bi > 0.1$: Internal temperature gradients significant

  6.4 Lumped Capacitance Model

For thin wafers ($Bi \ll 1$):

$$
\rho c_p V \frac{dT}{dt} = Q_{in} - h A (T - T_\infty) - \epsilon \sigma A (T^4 - T_{surr}^4)
$$

 Linearized solution (small temperature differences): 

$$
T(t) = T_\infty + (T_0 - T_\infty) e^{-t/\tau}
$$

 Thermal time constant: 

$$
\tau = \frac{\rho c_p V}{h A} = \frac{\rho c_p t_w}{h_{eff}}
$$

  6.5 Rapid Thermal Processing (RTP)

 Ramp rate: 

$$
\frac{dT}{dt} = \frac{\alpha_{abs} \cdot P_{lamp}}{\rho c_p t_w A}
$$

 Typical values: 

- Ramp rates: 50 - 200 °C/s
- Cooling rates: 30 - 100 °C/s (limited by radiation)

 Thermal non-uniformity sources: 

1. Edge effects (radiation loss)
2. Pattern-dependent absorption
3. Lamp non-uniformity

 

  7. The Thermal Budget Concept

  7.1 Definition

Cumulative measure of diffusion/reaction during thermal processing:

$$
\text{Thermal Budget} = \int_0^t D(T(t')) \, dt' = D_0 \int_0^t \exp\left(-\frac{E_a}{k_B T(t')}\right) dt'
$$

  7.2 Equivalent Time

Time at reference temperature $T_{ref}$ giving same thermal budget:

$$
t_{eq} = \int_0^t \exp\left[\frac{E_a}{k_B}\left(\frac{1}{T_{ref}} - \frac{1}{T(t')}\right)\right] dt'
$$

  7.3 Practical Implications

-  RTP advantage:  High peak T, short time → faster processing with same diffusion
-  Process integration:  Different thermal cycles can achieve identical dopant profiles
-  Design rule:  Minimize thermal budget to prevent dopant redistribution

 

  8. Coupled Reaction-Thermal Systems

  8.1 Energy Equation with Reaction

$$
\rho c_p \frac{\partial T}{\partial t} = k \nabla^2 T + (-\Delta H_r) \cdot r(C, T)
$$

 Coupled with species conservation: 

$$
\frac{\partial C}{\partial t} = D \nabla^2 C - r(C, T)
$$

  8.2 Key Dimensionless Numbers

| Number | Definition | Physical Meaning |
|  --|    |      |
|  Damköhler I  | $Da_I = \frac{k_r \tau}{1}$ | Reaction rate / Flow rate |
|  Damköhler II  | $Da_{II} = \frac{k_r L^2}{D}$ | Reaction rate / Diffusion rate |
|  Thermal Damköhler  | $Da_T = \frac{(-\Delta H) k_r C_0 L^2}{k_{th} T_0}$ | Heat generation / Conduction |
|  Péclet  | $Pe = \frac{v L}{D}$ | Convection / Diffusion |
|  Reynolds  | $Re = \frac{\rho v L}{\mu}$ | Inertial / Viscous forces |
|  Prandtl  | $Pr = \frac{\nu}{\alpha} = \frac{\mu c_p}{k}$ | Momentum / Thermal diffusion |
|  Schmidt  | $Sc = \frac{\nu}{D}$ | Momentum / Mass diffusion |
|  Lewis  | $Le = \frac{\alpha}{D} = \frac{Sc}{Pr}$ | Thermal / Mass diffusion |
|  Nusselt  | $Nu = \frac{h L}{k}$ | Total / Conductive heat transfer |
|  Sherwood  | $Sh = \frac{h_m L}{D}$ | Total / Diffusive mass transfer |

  8.3 Correlations

 Heat transfer in laminar flow: 

$$
Nu = 0.664 \, Re^{1/2} \, Pr^{1/3}
$$

 Mass transfer analogy: 

$$
Sh = 0.664 \, Re^{1/2} \, Sc^{1/3}
$$

 

  9. Reactor-Scale Modeling (CVD Chambers)

  9.1 Governing Equations

 Continuity: 

$$
\frac{\partial \rho}{\partial t} + \nabla \cdot (\rho \mathbf{v}) = 0
$$

 Momentum (Navier-Stokes): 

$$
\rho \frac{D\mathbf{v}}{Dt} = -\nabla P + \mu \nabla^2 \mathbf{v} + \frac{\mu}{3} \nabla(\nabla \cdot \mathbf{v}) + \rho \mathbf{g}
$$

 Species conservation: 

$$
\frac{\partial C_i}{\partial t} + \mathbf{v} \cdot \nabla C_i = D_i \nabla^2 C_i + R_i^{gas}
$$

 Energy: 

$$
\rho c_p \frac{DT}{Dt} = k \nabla^2 T + \sum_i (-\Delta H_i) R_i
$$

  9.2 Boundary Conditions at Wafer Surface

 Mass balance (deposition): 

$$
-D_i \frac{\partial C_i}{\partial z}\bigg|_{z=0} = R_i^{surface}(C_i|_0, T)
$$

 Heat balance: 

$$
-k \frac{\partial T}{\partial z}\bigg|_{z=0} = \sum_i (-\Delta H_i^{surf}) R_i^{surface}
$$

  9.3 Simplified Stagnation Flow Model

For horizontal reactor with wafer at bottom:

$$
\frac{d^2 C}{d z^2} - \frac{v_z}{D} \frac{d C}{d z} = 0
$$

 Solution: 

$$
C(z) = C_{bulk} - (C_{bulk} - C_s) \frac{\int_0^z \exp\left(\int_0^{z'} \frac{v_z}{D} dz''\right) dz'}{\int_0^\delta \exp\left(\int_0^{z'} \frac{v_z}{D} dz''\right) dz'}
$$

 

  10. Nucleation and Growth Kinetics

  10.1 Classical Nucleation Theory

 Nucleation rate: 

$$
J = Z \beta^* N_0 \exp\left(-\frac{\Delta G^*}{k_B T}\right)
$$

 Where: 

- $J$ = nucleation rate $[\text{nuclei} \cdot \text{m}^{-2} \cdot \text{s}^{-1}]$
- $Z$ = Zeldovich factor $(\approx 0.01 - 0.1)$
- $\beta^*$ = attachment rate to critical nucleus
- $N_0$ = density of nucleation sites
- $\Delta G^*$ = free energy barrier

  10.2 Critical Nucleus

 Critical radius: 

$$
r^* = \frac{2 \gamma V_m}{\Delta \mu} = \frac{2 \gamma V_m}{k_B T \ln(S)}
$$

 Free energy barrier: 

$$
\Delta G^* = \frac{16 \pi \gamma^3 V_m^2}{3 (k_B T \ln S)^2} = \frac{4 \pi \gamma (r^*)^2}{3}
$$

 Where: 

- $\gamma$ = surface/interface energy $[\text{J} \cdot \text{m}^{-2}]$
- $V_m$ = molecular volume $[\text{m}^3]$
- $\Delta \mu$ = chemical potential driving force
- $S$ = supersaturation ratio

  10.3 Island Density Scaling

For thin film growth:

$$
N_{islands} \sim \left(\frac{F}{D_s}\right)^\chi
$$

 Where: 

- $F$ = deposition flux
- $D_s$ = surface diffusion coefficient
- $\chi = \frac{i^*}{i^* + 2}$ where $i^*$ = critical nucleus size

  10.4 Growth Modes

| Mode | Condition | Description |
|  |   --|    -|
|  Frank-van der Merwe  | $\gamma_s > \gamma_f + \gamma_{int}$ | Layer-by-layer |
|  Volmer-Weber  | $\gamma_s < \gamma_f + \gamma_{int}$ | 3D islands |
|  Stranski-Krastanov  | Intermediate | Layer then islands |

 

  11. Plasma/Etch Kinetics

  11.1 Ion-Enhanced Etching

 General rate equation: 

$$
ER = k_0 \Gamma_{neutral} \left(1 + \beta \sqrt{E_{ion}} \cdot \Gamma_{ion}\right)
$$

 Where: 

- $ER$ = etch rate
- $\Gamma_{neutral}$ = neutral species flux
- $\Gamma_{ion}$ = ion flux
- $E_{ion}$ = ion energy
- $\beta$ = synergy parameter

  11.2 Ion Angular Distribution

For directional etching, ion angular spread matters:

$$
f(\theta) \propto \cos^n(\theta)
$$

 Effective flux to feature bottom: 

$$
\Gamma_{eff} = \Gamma_0 \cdot \Omega_{solid} / (2\pi)
$$

  11.3 Aspect Ratio Dependent Etching (ARDE)

 Knudsen number: 

$$
Kn = \frac{\lambda}{d}
$$

 Where: 

- $\lambda$ = mean free path
- $d$ = feature width

 Regimes: 

- $Kn < 0.01$: Continuum (viscous flow)
- $Kn > 10$: Molecular (Knudsen flow)
- $0.01 < Kn < 10$: Transition

 Knudsen diffusion coefficient: 

$$
D_{Kn} = \frac{d}{3} \sqrt{\frac{8 k_B T}{\pi m}}
$$

  11.4 Etch Profile Evolution

 Surface advancement equation: 

$$
\frac{\partial z}{\partial t} = -ER(x, z, \theta) \cdot \hat{n}
$$

 Level-set formulation: 

$$
\frac{\partial \phi}{\partial t} + V_n |\nabla \phi| = 0
$$

 

  12. Advanced Mathematical Methods

  12.1 Level-Set Method

Surface implicitly defined as $\phi(\mathbf{x}, t) = 0$:

$$
\frac{\partial \phi}{\partial t} + V_n |\nabla \phi| = 0
$$

 Normal vector: 

$$
\hat{n} = \frac{\nabla \phi}{|\nabla \phi|}
$$

 Curvature: 

$$
\kappa = \nabla \cdot \hat{n} = \nabla \cdot \left(\frac{\nabla \phi}{|\nabla \phi|}\right)
$$

  12.2 Phase-Field Method

Order parameter $\phi$ evolves according to:

$$
\tau \frac{\partial \phi}{\partial t} = W^2 \nabla^2 \phi + \phi(1-\phi)\left(\phi - \frac{1}{2} + \lambda u\right)
$$

 Coupled with thermal field: 

$$
\frac{\partial u}{\partial t} = D \nabla^2 u + \frac{1}{2} \frac{\partial \phi}{\partial t}
$$

 Where: 

- $\phi$ = phase field (0 = liquid, 1 = solid)
- $u$ = dimensionless temperature
- $\tau$ = relaxation time
- $W$ = interface width
- $\lambda$ = coupling strength

  12.3 Kinetic Monte Carlo (kMC)

 Master equation: 

$$
\frac{dP_i}{dt} = \sum_j \left(W_{ji} P_j - W_{ij} P_i\right)
$$

 Transition rates: 

$$
W_{ij} = \nu_0 \exp\left(-\frac{E_{ij}}{k_B T}\right)
$$

 Where: 

- $P_i$ = probability of configuration $i$
- $W_{ij}$ = transition rate from state $i$ to $j$
- $\nu_0$ = attempt frequency $(\approx 10^{12} - 10^{13} \, \text{s}^{-1})$
- $E_{ij}$ = activation energy for transition

  12.4 Numerical Methods for PDEs

 Stability criterion (explicit schemes): 

Heat equation:
$$
\Delta t < \frac{(\Delta x)^2}{2 \alpha}
$$

Diffusion equation:
$$
\Delta t < \frac{(\Delta x)^2}{2 D}
$$

 Common schemes: 

| Method | Order | Stability |
|  --|  -|   --|
| Forward Euler | $O(\Delta t)$ | Conditional |
| Backward Euler | $O(\Delta t)$ | Unconditional |
| Crank-Nicolson | $O(\Delta t^2)$ | Unconditional |
| ADI | $O(\Delta t^2)$ | Unconditional |

 

  13. Process Control Mathematics

  13.1 Uniformity Metrics

 Mean: 

$$
\bar{x} = \frac{1}{N} \sum_{i=1}^{N} x_i
$$

 Standard deviation: 

$$
\sigma = \sqrt{\frac{1}{N} \sum_{i=1}^{N} (x_i - \bar{x})^2}
$$

 Coefficient of variation: 

$$
CV = \frac{\sigma}{\bar{x}} \times 100\%
$$

 Range-based uniformity: 

$$
U = \frac{x_{max} - x_{min}}{2 \bar{x}} \times 100\%
$$

  13.2 Process Capability Indices

 Process capability: 

$$
C_p = \frac{USL - LSL}{6\sigma}
$$

 Process capability index (centered): 

$$
C_{pk} = \min\left(\frac{USL - \mu}{3\sigma}, \frac{\mu - LSL}{3\sigma}\right)
$$

 Where: 

- $USL$ = upper specification limit
- $LSL$ = lower specification limit
- $\mu$ = process mean
- $\sigma$ = process standard deviation

 Interpretation: 

| $C_{pk}$ | Process Quality |
|   -|     --|
| < 1.0 | Not capable |
| 1.0 - 1.33 | Marginally capable |
| 1.33 - 1.67 | Capable |
| > 1.67 | Highly capable |

  13.3 Six Sigma Metrics

 Defects per million opportunities: 

$$
DPMO = 10^6 \times P(|X - \mu| > 3\sigma)
$$

 Sigma level: 

$$
\sigma_{level} = \Phi^{-1}\left(1 - \frac{DPMO}{10^6}\right) + 1.5
$$

 

  Physical Constants

| Constant | Symbol | Value |
|   -|  --|  -|
| Boltzmann constant | $k_B$ | 1.381 × 10⁻²³ J/K |
| Planck constant | $h$ | 6.626 × 10⁻³⁴ J s |
| Gas constant | $R$ | 8.314 J/(mol K) |
| Avogadro number | $N_A$ | 6.022 × 10²³ mol⁻¹ |
| Stefan-Boltzmann | $\sigma$ | 5.67 × 10⁻⁸ W/(m² K⁴) |
| Elementary charge | $e$ | 1.602 × 10⁻¹⁹ C |

 

  Silicon Material Properties

| Property | Symbol | Value (300 K) | Units |
|   -|  --|     |  -|
| Density | $\rho$ | 2329 | kg/m³ |
| Thermal conductivity | $k$ | 148 | W/(m K) |
| Specific heat | $c_p$ | 700 | J/(kg K) |
| Thermal diffusivity | $\alpha$ | 9.1 × 10⁻⁵ | m²/s |
| Intrinsic carrier conc. | $n_i$ | 1.5 × 10¹⁰ | cm⁻³ |
| Lattice constant | $a$ | 5.431 | Å |

 

  Mathematical Functions Reference

  Error Function

$$
\text{erf}(z) = \frac{2}{\sqrt{\pi}} \int_0^z e^{-u^2} du
$$

  Complementary Error Function

$$
\text{erfc}(z) = 1 - \text{erf}(z) = \frac{2}{\sqrt{\pi}} \int_z^\infty e^{-u^2} du
$$

  Approximation (for $z > 0$)

$$
\text{erfc}(z) \approx \frac{e^{-z^2}}{z\sqrt{\pi}} \left(1 - \frac{1}{2z^2} + \frac{3}{4z^4} - ...\right)
$$

  Gaussian Integral

$$
\int_{-\infty}^{\infty} e^{-ax^2} dx = \sqrt{\frac{\pi}{a}}
$$