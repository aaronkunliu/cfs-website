  Heat Transfer: Mathematical Modeling



   1. Introduction

    1.1 Critical Thermal Processes in Semiconductor Fabrication

Nearly every process step in semiconductor manufacturing involves precise thermal control:

-  Thermal Oxidation  (800–1200°C)
  - Growth of gate oxides ($\text{SiO}_2$)
  - Dry and wet oxidation regimes
  - Deal-Grove model for oxide growth kinetics

-  Chemical Vapor Deposition (CVD) 
  - Thermally-activated gas-phase and surface reactions
  - LPCVD, PECVD, MOCVD variants
  - Film deposition rates strongly temperature-dependent

-  Rapid Thermal Processing (RTP) 
  - Heating rates: 50–300°C/s
  - Applications: annealing, dopant activation, silicidation
  - Critical for minimizing thermal budget

-  Diffusion Processes 
  - Dopant redistribution at elevated temperatures
  - Fick's laws coupled with thermal field

-  Epitaxial Growth 
  - Single-crystal layer deposition
  - Precise temperature control for defect-free growth

-  Plasma Etching 
  - Ion bombardment generates localized heating
  - Thermal effects on etch selectivity and profile

    1.2 Why Temperature Uniformity Matters

Temperature non-uniformity across the wafer causes:

- Film thickness variation: $\Delta d / d \propto \Delta T$
- Dopant concentration gradients
- Thermal stress and slip dislocations
- Device parameter spread affecting yield

 Target uniformity:  Often $\pm 1$–$2°C$ across 300mm wafer



   2. Heat Transfer Mechanisms

    2.1 Conduction

     Fourier's Law (Heat Flux)

$$
\vec{q} = -k \nabla T
$$

where:

- $\vec{q}$ = heat flux vector $[\text{W/m}^2]$
- $k$ = thermal conductivity [W/(m$\cdot$K)]
- $\nabla T$ = temperature gradient $[\text{K/m}]$

     Transient Heat Diffusion Equation

 General form with internal heat generation: 

$$
\rho c_p \frac{\partial T}{\partial t} = \nabla \cdot (k \nabla T) + \dot{Q}
$$

 Cartesian coordinates (3D): 

$$
\rho c_p \frac{\partial T}{\partial t} = \frac{\partial}{\partial x}\left(k\frac{\partial T}{\partial x}\right) + \frac{\partial}{\partial y}\left(k\frac{\partial T}{\partial y}\right) + \frac{\partial}{\partial z}\left(k\frac{\partial T}{\partial z}\right) + \dot{Q}
$$

 Cylindrical coordinates (natural for circular wafers): 

$$
\rho c_p \frac{\partial T}{\partial t} = \frac{1}{r}\frac{\partial}{\partial r}\left(kr\frac{\partial T}{\partial r}\right) + \frac{1}{r^2}\frac{\partial}{\partial \theta}\left(k\frac{\partial T}{\partial \theta}\right) + \frac{\partial}{\partial z}\left(k\frac{\partial T}{\partial z}\right) + \dot{Q}
$$

     Thermal Diffusivity

$$
\alpha = \frac{k}{\rho c_p} \quad [\text{m}^2/\text{s}]
$$

 Silicon values: 

- At 300K: $\alpha \approx 0.8 \times 10^{-4}$ m²/s
- At 1200K: $\alpha \approx 0.2 \times 10^{-4}$ m²/s (decreases with temperature)

    2.2 Radiation

     Stefan-Boltzmann Law

 Net radiative heat flux from a surface: 

$$
q_{\text{rad}} = \epsilon \sigma (T_s^4 - T_{\text{surr}}^4)
$$

where:

- $\epsilon$ = surface emissivity (0 to 1)
- $\sigma = 5.670 \times 10^{-8}$ W/m²K⁴ (Stefan-Boltzmann constant)
- $T_s$ = surface temperature [K]
- $T_{\text{surr}}$ = surrounding temperature [K]

     Radiosity Method for Enclosures

For a system of $N$ surfaces exchanging radiation:

$$
J_i = \epsilon_i \sigma T_i^4 + (1 - \epsilon_i) \sum_{j=1}^{N} F_{ij} J_j
$$

where:

- $J_i$ = radiosity of surface $i$ [W/m²]
- $F_{ij}$ = view factor from surface $i$ to surface $j$

 View factor reciprocity: 

$$
A_i F_{ij} = A_j F_{ji}
$$

 Enclosure rule: 

$$
\sum_{j=1}^{N} F_{ij} = 1
$$

     Net Heat Transfer Between Two Surfaces

$$
q_{1 \to 2} = \frac{\sigma (T_1^4 - T_2^4)}{\frac{1-\epsilon_1}{\epsilon_1 A_1} + \frac{1}{A_1 F_{12}} + \frac{1-\epsilon_2}{\epsilon_2 A_2}}
$$

    2.3 Convection

     Newton's Law of Cooling

$$
q_{\text{conv}} = h(T_s - T_\infty)
$$

where:

- $h$ = convective heat transfer coefficient [W/m²K]
- $T_s$ = surface temperature
- $T_\infty$ = bulk fluid temperature

     Correlations for Heat Transfer Coefficient

 Forced convection over flat plate (laminar): 

$$
Nu_x = 0.332 \, Re_x^{1/2} \, Pr^{1/3}
$$

 Natural convection from horizontal plate: 

$$
Nu = C \cdot Ra^n
$$

where $C$ and $n$ depend on geometry and orientation.



   3. Dimensionless Parameters

    3.1 Key Dimensionless Numbers

| Parameter | Definition | Physical Interpretation |
|-----------|------------|------------------------|
|  Biot number  | $Bi = \dfrac{hL}{k}$ | Surface thermal resistance vs. internal conduction resistance |
|  Fourier number  | $Fo = \dfrac{\alpha t}{L^2}$ | Dimensionless time; ratio of heat conduction rate to storage rate |
|  Nusselt number  | $Nu = \dfrac{hL}{k_f}$ | Ratio of convective to conductive heat transfer in fluid |
|  Prandtl number  | $Pr = \dfrac{\nu}{\alpha_f}$ | Ratio of momentum diffusivity to thermal diffusivity |
|  Rayleigh number  | $Ra = \dfrac{g\beta\Delta T L^3}{\nu \alpha}$ | Buoyancy-driven flow strength |
|  Peclet number  | $Pe = \dfrac{vL}{\alpha}$ | Advective transport vs. diffusive transport |
|  Reynolds number  | $Re = \dfrac{\rho v L}{\mu}$ | Inertial forces vs. viscous forces |

    3.2 Critical Biot Number Analysis

 Lumped capacitance validity: 

- If $Bi < 0.1$: Internal temperature gradients negligible
- Wafer can be treated as isothermal through thickness
- Simplifies to ODE instead of PDE

 For a silicon wafer: 

$$
Bi = \frac{h \cdot d}{k_{Si}}
$$

where $d$ = wafer thickness (typically 775 μm for 300mm wafers)



   4. Modeling Hierarchy

    4.1 Level 0: Lumped Capacitance Model

 Applicability:  $Bi \ll 0.1$ (thin wafer, high thermal conductivity)

 Governing equation: 

$$
\rho V c_p \frac{dT}{dt} = Q_{\text{in}} - Q_{\text{out}}
$$

 For wafer under lamp heating with radiation and convection losses: 

$$
\rho \cdot d \cdot c_p \frac{dT}{dt} = \alpha_{\text{abs}}(\lambda, T) \cdot q_{\text{lamp}} - \epsilon(T) \sigma (T^4 - T_{\text{wall}}^4) - h(T - T_{\text{gas}})
$$

where:

- $d$ = wafer thickness [m]
- $\alpha_{\text{abs}}$ = spectral absorptivity
- $q_{\text{lamp}}$ = incident lamp irradiance [W/m²]

    4.2 Level 1: One-Dimensional Model (Through-Thickness)

 Governing equation: 

$$
\rho c_p \frac{\partial T}{\partial t} = k \frac{\partial^2 T}{\partial z^2}
$$

 Boundary condition at top surface ($z = 0$): 

$$
-k \frac{\partial T}{\partial z}\bigg|_{z=0} = \alpha_{\text{abs}} \cdot q_{\text{lamp}} - \epsilon \sigma T^4 - h(T - T_g)
$$

 Boundary condition at bottom surface ($z = d$): 

$$
-k \frac{\partial T}{\partial z}\bigg|_{z=d} = q_{\text{support}} + \epsilon_b \sigma (T^4 - T_{\text{susceptor}}^4)
$$

    4.3 Level 2: Two-Dimensional Axisymmetric Model

 For radially-symmetric heating: 

$$
\rho c_p \frac{\partial T}{\partial t} = \frac{1}{r}\frac{\partial}{\partial r}\left(kr\frac{\partial T}{\partial r}\right) + \frac{\partial}{\partial z}\left(k\frac{\partial T}{\partial z}\right) + \dot{Q}(r,z,t)
$$

 Edge boundary condition (captures edge losses): 

$$
-k \frac{\partial T}{\partial r}\bigg|_{r=R} = \epsilon_{\text{edge}} \sigma (T^4 - T_{\text{wall}}^4) + h_{\text{edge}}(T - T_g)
$$

    4.4 Level 3: Full Three-Dimensional Model

 Required for: 

- Patterned wafers with varying emissivity
- Non-axisymmetric lamp configurations
- Complex chamber geometries

 General form: 

$$
\rho(T) c_p(T) \frac{\partial T}{\partial t} = \nabla \cdot [k(T) \nabla T] + \dot{Q}(\vec{x}, t)
$$



   5. Temperature-Dependent Properties

    5.1 Silicon Thermal Conductivity

 Power-law model: 

$$
k(T) = k_{300} \left(\frac{300}{T}\right)^{n}
$$

where:

- $k_{300} \approx 148$ W/(m$\cdot$K)
- $n \approx 1.3$ to $1.6$

 Typical values: 

| Temperature (K) | $k$ [W/(m$\cdot$K)] |
|-----------------|-------------|
| 300 | 148 |
| 500 | 80 |
| 800 | 42 |
| 1200 | 25 |

    5.2 Silicon Specific Heat

 Polynomial fit: 

$$
c_p(T) = a_0 + a_1 T + a_2 T^2
$$

- $c_p(300K) \approx 712$ J/(kg$\cdot$K)
- $c_p(1200K) \approx 920$ J/(kg$\cdot$K)

    5.3 Silicon Optical Properties

 Absorption coefficient: 

$$
\alpha_{\text{opt}}(\lambda, T) = \alpha_0(\lambda) \exp\left(\frac{E_g(T) - E_g(300)}{k_B T}\right)
$$

 Key behavior: 

- Silicon is transparent to IR at low temperatures ($\lambda > 1.1$ μm)
- Becomes opaque above ~700°C as bandgap shrinks
- Critical for lamp heating absorption modeling

    5.4 Silicon Emissivity

 Spectral emissivity model: 

$$
\epsilon(\lambda, T) = \frac{(1 - R(\lambda, T))^2 (1 - \exp(-\alpha_{\text{opt}} d))}{1 - R^2 \exp(-2\alpha_{\text{opt}} d)}
$$

where $R$ = surface reflectivity



   6. Process-Specific Models

    6.1 Rapid Thermal Processing (RTP)

     Wafer Energy Balance

$$
\rho c_p d \frac{\partial T}{\partial t} = \int_0^\infty \alpha(\lambda, T) I_{\text{lamp}}(\lambda) \, d\lambda - \epsilon(T) \sigma T^4 + h(T_g - T) + q_{\text{support}}
$$

     Lamp Radiation Model

 Tungsten-halogen lamp spectrum (Planck distribution): 

$$
I_{\text{lamp}}(\lambda) = \frac{2\pi h c^2}{\lambda^5} \cdot \frac{1}{\exp\left(\frac{hc}{\lambda k_B T_{\text{filament}}}\right) - 1} \cdot \eta_{\text{optics}} \cdot F_{\text{lamp}\to\text{wafer}}
$$

     Temperature Non-Uniformity Sources

-  Radial non-uniformity:  Edge sees more cold chamber wall
-  Lamp pattern effects:  Discrete lamp positions create intensity variations
-  Patterned wafer effects:  Different structures have different emissivity/absorptivity

    6.2 Chemical Vapor Deposition (CVD)

     Coupled Transport Equations

 Gas-phase energy equation: 

$$
\rho_g c_{p,g}\left(\frac{\partial T}{\partial t} + \vec{v} \cdot \nabla T\right) = \nabla \cdot (k_g \nabla T) + \sum_i \Delta H_i R_i
$$

 Species continuity: 

$$
\frac{\partial C_i}{\partial t} + \vec{v} \cdot \nabla C_i = D_i \nabla^2 C_i + R_i(T, \{C_j\})
$$

 Momentum equation (Navier-Stokes): 

$$
\rho\left(\frac{\partial \vec{v}}{\partial t} + \vec{v} \cdot \nabla \vec{v}\right) = -\nabla p + \mu \nabla^2 \vec{v} + \rho \vec{g}
$$

     Arrhenius Reaction Kinetics

$$
R = A \exp\left(-\frac{E_a}{RT}\right) \prod_j C_j^{n_j}
$$

where:

- $A$ = pre-exponential factor
- $E_a$ = activation energy [J/mol]
- $R$ = gas constant = 8.314 J/(mol$\cdot$K)

    6.3 Batch Furnace Processing

 Radiation exchange network: 

- Wafer-to-wafer exchange
- Wafer-to-susceptor exchange
- Wafer-to-chamber wall exchange

 Radiosity system (matrix form): 

$$
[\mathbf{I} - \mathbf{F}(\mathbf{I} - \boldsymbol{\epsilon})] \cdot \mathbf{J} = \boldsymbol{\epsilon} \sigma \mathbf{T}^4
$$



   7. Numerical Solution Methods

    7.1 Finite Difference Method (FDM)

     Explicit Scheme (Forward Euler)

 1D discretization: 

$$
T_i^{n+1} = T_i^n + \frac{\alpha \Delta t}{(\Delta x)^2}(T_{i+1}^n - 2T_i^n + T_{i-1}^n)
$$

 Stability criterion (CFL condition): 

$$
\Delta t \leq \frac{(\Delta x)^2}{2\alpha}
$$

 2D extension: 

$$
\Delta t \leq \frac{1}{2\alpha}\left(\frac{1}{(\Delta x)^2} + \frac{1}{(\Delta y)^2}\right)^{-1}
$$

     Implicit Scheme (Backward Euler)

$$
T_i^{n+1} - \frac{\alpha \Delta t}{(\Delta x)^2}(T_{i+1}^{n+1} - 2T_i^{n+1} + T_{i-1}^{n+1}) = T_i^n
$$

-  Unconditionally stable 
- Requires solving tridiagonal system each time step
- Thomas algorithm: $O(N)$ complexity

     Crank-Nicolson Scheme

$$
T_i^{n+1} - \frac{\alpha \Delta t}{2(\Delta x)^2}(T_{i+1}^{n+1} - 2T_i^{n+1} + T_{i-1}^{n+1}) = T_i^n + \frac{\alpha \Delta t}{2(\Delta x)^2}(T_{i+1}^n - 2T_i^n + T_{i-1}^n)
$$

- Second-order accurate in time
- Unconditionally stable

    7.2 Finite Element Method (FEM)

     Weak Form Derivation

Multiply heat equation by test function $w$, integrate over domain $\Omega$:

$$
\int_\Omega \rho c_p \frac{\partial T}{\partial t} w \, d\Omega + \int_\Omega k \nabla T \cdot \nabla w \, d\Omega = \int_\Omega \dot{Q} w \, d\Omega + \int_{\partial\Omega} q_n w \, d\Gamma
$$

     Galerkin Discretization

Approximate temperature:

$$
T(\vec{x}, t) \approx \sum_{j=1}^{N} T_j(t) \phi_j(\vec{x})
$$

where $\phi_j$ are shape functions.

     Matrix System

$$
[\mathbf{C}]\{\dot{\mathbf{T}}\} + [\mathbf{K}]\{\mathbf{T}\} = \{\mathbf{F}\}
$$

where:

- $[\mathbf{C}]$ = capacitance matrix: $C_{ij} = \int_\Omega \rho c_p \phi_i \phi_j \, d\Omega$
- $[\mathbf{K}]$ = conductivity matrix: $K_{ij} = \int_\Omega k \nabla\phi_i \cdot \nabla\phi_j \, d\Omega$
- $\{\mathbf{F}\}$ = load vector: $F_i = \int_\Omega \dot{Q} \phi_i \, d\Omega + \int_{\partial\Omega} q_n \phi_i \, d\Gamma$

    7.3 Handling Nonlinearities

     Radiation Term Linearization

$$
\sigma(T^4 - T_{\text{amb}}^4) \approx h_r(T - T_{\text{amb}})
$$

where:

$$
h_r = 4\epsilon\sigma T_m^3
$$

and $T_m = (T + T_{\text{amb}})/2$

     Newton-Raphson Iteration

For nonlinear system $\mathbf{R}(\mathbf{T}) = 0$:

$$
\mathbf{T}^{(k+1)} = \mathbf{T}^{(k)} - \left[\frac{\partial \mathbf{R}}{\partial \mathbf{T}}\right]^{-1} \mathbf{R}(\mathbf{T}^{(k)})
$$

     Picard Iteration (Successive Substitution)

1. Evaluate properties at $T^{(k)}$
2. Solve linear system for $T^{(k+1)}$
3. Check convergence: $\|T^{(k+1)} - T^{(k)}\| < \epsilon$
4. Repeat until converged



   8. Coupled Multi-Physics

    8.1 Thermal-Mechanical Coupling

     Thermoelastic Stress

$$
\sigma_{ij} = C_{ijkl}\left(\epsilon_{kl} - \alpha_{\text{th}}(T)\Delta T \cdot \delta_{kl}\right)
$$

where:

- $C_{ijkl}$ = elastic stiffness tensor
- $\alpha_{\text{th}}$ = coefficient of thermal expansion
- $\Delta T = T - T_{\text{ref}}$

     Silicon Thermal Expansion

$$
\alpha_{\text{th}}(T) = 2.6 \times 10^{-6} + 3.2 \times 10^{-9}(T - 300) \quad [\text{K}^{-1}]
$$

     Slip Dislocation Criterion

Slip occurs when resolved shear stress exceeds critical value:

$$
\tau_{\text{resolved}} > \tau_{\text{crit}}(T)
$$

 Critical resolved shear stress: 

$$
\tau_{\text{crit}}(T) = \tau_0 \exp\left(\frac{E_a}{k_B T}\right)
$$

    8.2 Thermal-Electrical Coupling (Plasma)

     Joule Heating

$$
\dot{Q}_{\text{Joule}} = \sigma_e |\vec{E}|^2
$$

     Two-Temperature Model

For non-equilibrium plasmas:

$$
\frac{\partial (\frac{3}{2}n_e k_B T_e)}{\partial t} = \nabla \cdot (\kappa_e \nabla T_e) + P_{\text{in}} - P_{\text{loss}}
$$

$$
\rho c_p \frac{\partial T_g}{\partial t} = \nabla \cdot (k_g \nabla T_g) + Q_{e \to g}
$$

where $Q_{e \to g}$ = energy transfer from electrons to gas

    8.3 Thermal-Chemical Coupling (CVD)

 Deposition rate (Arrhenius form): 

$$
\dot{m} = k_s C_{\text{surf}} = k_0 \exp\left(-\frac{E_a}{RT_{\text{surf}}}\right) C_{\text{surf}}
$$

 Surface reaction boundary condition: 

$$
-D \frac{\partial C}{\partial n}\bigg|_{\text{surf}} = k_s C_{\text{surf}}
$$



   9. Analytical Solutions

    9.1 Semi-Infinite Solid with Constant Surface Heat Flux

 Temperature distribution: 

$$
T(z,t) - T_i = \frac{2q_s}{k}\sqrt{\frac{\alpha t}{\pi}}\exp\left(-\frac{z^2}{4\alpha t}\right) - \frac{q_s z}{k}\text{erfc}\left(\frac{z}{2\sqrt{\alpha t}}\right)
$$

 Surface temperature: 

$$
T(0,t) - T_i = \frac{2q_s}{k}\sqrt{\frac{\alpha t}{\pi}}
$$

 Thermal penetration depth: 

$$
\delta_{\text{th}} \approx \sqrt{\alpha t}
$$

    9.2 Slab with Symmetric Convection

 Eigenfunction expansion: 

$$
\frac{T - T_\infty}{T_i - T_\infty} = \sum_{n=1}^{\infty} C_n \cos(\lambda_n x/L) \exp(-\lambda_n^2 Fo)
$$

where eigenvalues $\lambda_n$ satisfy:

$$
\lambda_n \tan(\lambda_n) = Bi
$$

    9.3 Lumped Capacitance with Radiation

 Nonlinear ODE: 

$$
\rho V c_p \frac{dT}{dt} = -\epsilon \sigma A (T^4 - T_{\text{amb}}^4)
$$

 Implicit solution: 

$$
t = \frac{\rho V c_p}{4\epsilon \sigma A T_{\text{amb}}^3}\left[\ln\frac{T_{\text{amb}}+T}{T_{\text{amb}}-T} - \ln\frac{T_{\text{amb}}+T_i}{T_{\text{amb}}-T_i} + 2\arctan\frac{T}{T_{\text{amb}}} - 2\arctan\frac{T_i}{T_{\text{amb}}}\right]
$$



   10. Advanced Topics

    10.1 Inverse Heat Transfer Problems

 Problem formulation: 

Given temperature measurements $T_{\text{meas}}(x_i, t_j)$, find heat flux $q(t)$:

$$
\min_{q(t)} \sum_{i,j} \left[T_{\text{meas}}(x_i, t_j) - T_{\text{model}}(x_i, t_j; q)\right]^2
$$

 Ill-posed nature:  Small measurement noise $\Rightarrow$ large solution oscillations

 Tikhonov regularization: 

$$
\min_{q} \left\{\|\mathbf{T}_{\text{meas}} - \mathbf{T}_{\text{model}}\|^2 + \lambda\|\mathbf{L}q\|^2\right\}
$$

where $\lambda$ = regularization parameter, $\mathbf{L}$ = regularization operator

    10.2 Model Order Reduction

     Proper Orthogonal Decomposition (POD)

Extract dominant modes from simulation data:

$$
T(\vec{x}, t) \approx \sum_{k=1}^{M} a_k(t) \phi_k(\vec{x})
$$

where $M \ll N$ (full model DOF)

     Thermal RC Network Model

Represent wafer as network of thermal resistances and capacitances:

$$
C_i \frac{dT_i}{dt} = \sum_j \frac{T_j - T_i}{R_{ij}} + Q_i
$$

    10.3 Uncertainty Quantification

     Monte Carlo Method

1. Sample uncertain parameters: $k, \epsilon, h, \ldots$
2. Run forward model for each sample
3. Compute statistics: $\mu_T$, $\sigma_T$

     Sensitivity Analysis

$$
S_k = \frac{\partial T}{\partial k}, \quad S_\epsilon = \frac{\partial T}{\partial \epsilon}, \quad \ldots
$$

 First-order uncertainty propagation: 

$$
\sigma_T^2 \approx \sum_i \left(\frac{\partial T}{\partial p_i}\right)^2 \sigma_{p_i}^2
$$



   Material Properties:

    Silicon (Single Crystal)

| Property | Symbol | Value at 300K | Temperature Dependence |
|----------|--------|---------------|----------------------|
| Density | $\rho$ | 2330 kg/m³ | Weak |
| Thermal conductivity | $k$ | 148 W/(m$\cdot$K) | $k \propto T^{-1.3}$ |
| Specific heat | $c_p$ | 712 J/(kg$\cdot$K) | Increases with $T$ |
| Thermal diffusivity | $\alpha$ | $0.89 \times 10^{-4}$ m²/s | Decreases with $T$ |
| Emissivity | $\epsilon$ | 0.2–0.7 | Complex $\epsilon(T,\lambda)$ |
| CTE | $\alpha_{\text{th}}$ | $2.6 \times 10^{-6}$ K⁻¹ | Increases with $T$ |

    Silicon Dioxide ($\text{SiO}_2$)

| Property | Symbol | Value at 300K |
|----------|--------|---------------|
| Density | $\rho$ | 2200 kg/m³ |
| Thermal conductivity | $k$ | 1.4 W/(m$\cdot$K) |
| Specific heat | $c_p$ | 730 J/(kg$\cdot$K) |



   Common Boundary Conditions:

    Prescribed Temperature (Dirichlet)

$$
T = T_{\text{prescribed}} \quad \text{on } \Gamma_D
$$

    Prescribed Heat Flux (Neumann)

$$
-k\frac{\partial T}{\partial n} = q_{\text{prescribed}} \quad \text{on } \Gamma_N
$$

    Convection (Robin)

$$
-k\frac{\partial T}{\partial n} = h(T - T_\infty) \quad \text{on } \Gamma_R
$$

    Radiation (Nonlinear Robin)

$$
-k\frac{\partial T}{\partial n} = \epsilon\sigma(T^4 - T_{\text{surr}}^4) \quad \text{on } \Gamma_{rad}
$$

    Combined Convection + Radiation

$$
-k\frac{\partial T}{\partial n} = h(T - T_\infty) + \epsilon\sigma(T^4 - T_{\text{surr}}^4) \quad \text{on } \Gamma
$$



   Notation:

| Symbol | Description | SI Units |
|--------|-------------|----------|
| $T$ | Temperature | K |
| $t$ | Time | s |
| $k$ | Thermal conductivity | W/(m$\cdot$K) |
| $\rho$ | Density | kg/m³ |
| $c_p$ | Specific heat capacity | J/(kg$\cdot$K) |
| $\alpha$ | Thermal diffusivity | m²/s |
| $h$ | Heat transfer coefficient | W/(m²$\cdot$K) |
| $\epsilon$ | Emissivity | — |
| $\sigma$ | Stefan-Boltzmann constant | W/(m²$\cdot$K⁴) |
| $q$ | Heat flux | W/m² |
| $\dot{Q}$ | Volumetric heat generation | W/m³ |
| $Bi$ | Biot number | — |
| $Fo$ | Fourier number | — |
| $Nu$ | Nusselt number | — |