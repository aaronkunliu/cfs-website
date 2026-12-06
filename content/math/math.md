  Mathematics



  1. Lithography and Optics

Lithography—patterning circuits onto silicon—is the most mathematically intensive domain in semiconductor manufacturing.

   1.1 Fourier Optics

The foundation of optical lithography relies on  Fourier optics . The aerial image is computed via the  Hopkins imaging integral :

$$
I(x,y) = \int \int \int \int TCC(f_1, g_1, f_2, g_2) \cdot M(f_1, g_1) \cdot M^*(f_2, g_2) \cdot e^{2\pi i[(f_1 - f_2)x + (g_1 - g_2)y]} \, df_1 \, dg_1 \, df_2 \, dg_2
$$

where:

- $I(x,y)$ = Aerial image intensity at wafer plane
- $TCC$ = Transmission Cross Coefficient (4D function)
- $M(f,g)$ = Mask spectrum (Fourier transform of mask pattern)
- $M^*$ = Complex conjugate of mask spectrum

   1.2 Resolution Limits

Fundamental resolution limits derive from diffraction theory:

| Parameter | Formula | Description |
|-----------|---------|-------------|
|  Rayleigh Resolution  | $R = k_1 \cdot \dfrac{\lambda}{NA}$ | Minimum resolvable feature |
|  Depth of Focus  | $DOF = k_2 \cdot \dfrac{\lambda}{NA^2}$ | Usable focus range |
|  Modulation  | $M = \dfrac{I_{max} - I_{min}}{I_{max} + I_{min}}$ | Image contrast |

where:

- $\lambda$ = Wavelength of light (e.g., 193nm for ArF, 13.5nm for EUV)
- $NA$ = Numerical aperture of the projection lens
- $k_1, k_2$ = Process-dependent factors (typically $k_1 \approx 0.25$–$0.4$)

   1.3 Optical Proximity Correction (OPC)

OPC is fundamentally an  inverse problem :

$$
\min_{\text{mask}} \sum_{i=1}^{N} \left| \text{EPE}_i \right|^2 = \min_{\text{mask}} \sum_{i=1}^{N} \left| x_{\text{actual},i} - x_{\text{target},i} \right|^2
$$

Key OPC mathematical components:

-  Edge Placement Error (EPE) : Distance between printed and target edge
-  Cost function optimization : Gradient descent, conjugate gradient methods
-  Model-based OPC : Uses aerial image + resist models
-  Inverse Lithography Technology (ILT) : Pixel-based mask optimization

   1.4 EUV Stochastic Effects

At EUV wavelengths (13.5nm), photon shot noise becomes significant:

$$
\sigma_{\text{photon}} = \sqrt{\frac{1}{N_{\text{photons}}}} = \sqrt{\frac{h\nu}{E_{\text{dose}} \cdot A_{\text{pixel}}}}
$$

 Line Edge Roughness (LER)  is modeled as a spatial random process:

$$
\text{LER}_{3\sigma} = 3 \cdot \sqrt{\int_0^{\infty} PSD(f) \, df}
$$

where $PSD(f)$ is the power spectral density of edge fluctuations.



  2. Diffusion and Ion Implantation

   2.1 Fick's Laws of Diffusion

 Fick's First Law  (flux):

$$
J = -D \nabla C
$$

 Fick's Second Law  (concentration evolution):

$$
\frac{\partial C}{\partial t} = \nabla \cdot (D \nabla C)
$$

For  1D diffusion  with constant $D$:

$$
\frac{\partial C}{\partial t} = D \frac{\partial^2 C}{\partial x^2}
$$

 Solution for drive-in diffusion  (Gaussian profile):

$$
C(x,t) = \frac{Q}{\sqrt{\pi D t}} \exp\left(-\frac{x^2}{4Dt}\right)
$$

where:

- $C$ = Dopant concentration (atoms/cm³)
- $D$ = Diffusivity (cm²/s)
- $Q$ = Dose (atoms/cm²)
- $t$ = Diffusion time

   2.2 Temperature-Dependent Diffusivity

Diffusivity follows an  Arrhenius relationship :

$$
D(T) = D_0 \exp\left(-\frac{E_a}{k_B T}\right)
$$

where:

- $D_0$ = Pre-exponential factor (cm²/s)
- $E_a$ = Activation energy (eV)
- $k_B$ = Boltzmann constant ($8.617 \times 10^{-5}$ eV/K)
- $T$ = Temperature (K)

   2.3 Ion Implantation Profiles

 Gaussian approximation :

$$
C(x) = \frac{\Phi}{\sqrt{2\pi} \Delta R_p} \exp\left(-\frac{(x - R_p)^2}{2 \Delta R_p^2}\right)
$$

 Pearson IV distribution  (for asymmetric profiles):

$$
C(x) = C_{\text{peak}} \cdot \left[1 + \frac{(x - R_p)^2}{a^2}\right]^{-m} \exp\left(-\nu \arctan\frac{x - R_p}{a}\right)
$$

Key parameters:

- $\Phi$ = Implant dose (ions/cm²)
- $R_p$ = Projected range (mean depth)
- $\Delta R_p$ = Range straggle (standard deviation)
- Skewness $\gamma$ and kurtosis $\beta$ determine higher-order shape



  3. Plasma Physics and Etching

   3.1 Plasma Fundamentals

 Debye length  (characteristic shielding distance):

$$
\lambda_D = \sqrt{\frac{\varepsilon_0 k_B T_e}{n_e e^2}}
$$

 Plasma frequency :

$$
\omega_{pe} = \sqrt{\frac{n_e e^2}{\varepsilon_0 m_e}}
$$

 Bohm velocity  (ion velocity at sheath edge):

$$
u_B = \sqrt{\frac{k_B T_e}{M_i}}
$$

   3.2 Ion-Enhanced Etching Model

The etch rate combines physical sputtering and chemical etching:

$$
R_{\text{etch}} = R_{\text{chem}} + R_{\text{phys}} + R_{\text{synergy}}
$$

 Ion-enhanced chemical etching :

$$
R = k \cdot \Gamma_{\text{ion}} \cdot \Gamma_{\text{neutral}} \cdot f(\theta, E)
$$

where:

- $\Gamma_{\text{ion}}$ = Ion flux (ions/cm²·s)
- $\Gamma_{\text{neutral}}$ = Neutral reactant flux
- $f(\theta, E)$ = Angular and energy dependence

   3.3 Level Set Method for Topography

Surface evolution is tracked using the  level set equation :

$$
\frac{\partial \phi}{\partial t} + F |\nabla \phi| = 0
$$

where:

- $\phi(x,y,z,t)$ = Signed distance function
- $F$ = Local etch/deposition rate (normal velocity)
- Surface defined by $\phi = 0$

 Advantages :

- Handles topology changes (e.g., feature merging)
- Naturally tracks sharp corners
- Works in any number of dimensions



  4. Thin Film Deposition (CVD/ALD)

   4.1 CVD Transport Equations

 Species continuity :

$$
\frac{\partial C_i}{\partial t} + \nabla \cdot (\mathbf{v} C_i) = D_i \nabla^2 C_i + R_i
$$

 Momentum (Navier-Stokes) :

$$
\rho \left(\frac{\partial \mathbf{v}}{\partial t} + \mathbf{v} \cdot \nabla \mathbf{v}\right) = -\nabla p + \mu \nabla^2 \mathbf{v} + \rho \mathbf{g}
$$

 Energy :

$$
\rho c_p \frac{\partial T}{\partial t} = k \nabla^2 T + \sum_j \Delta H_j r_j
$$

   4.2 Dimensionless Numbers

| Number | Formula | Physical Meaning |
|--------|---------|------------------|
|  Reynolds  | $Re = \dfrac{\rho v L}{\mu}$ | Inertial vs. viscous forces |
|  Damköhler  | $Da = \dfrac{k_s L}{D}$ | Reaction vs. diffusion rate |
|  Thiele Modulus  | $\phi = L \sqrt{\dfrac{k_s}{D}}$ | Reaction-diffusion balance |
|  Knudsen  | $Kn = \dfrac{\lambda}{L}$ | Mean free path vs. feature size |

 Transport regimes :

- $Da \ll 1$: Reaction-limited (uniform deposition)
- $Da \gg 1$: Transport-limited (poor step coverage)

   4.3 Surface Reaction Kinetics

 Langmuir-Hinshelwood mechanism :

$$
r = \frac{k_s K_A K_B P_A P_B}{(1 + K_A P_A + K_B P_B)^2}
$$

 Sticking coefficient :

$$
s = s_0 (1 - \theta) \exp\left(-\frac{E_a}{k_B T}\right)
$$

where $\theta$ is surface coverage.



  5. Thermal Processing

   5.1 Heat Conduction Equation

$$
\rho c_p \frac{\partial T}{\partial t} = \nabla \cdot (k \nabla T) + Q_{\text{source}}
$$

For  1D steady-state  with constant $k$:

$$
\frac{d^2 T}{dx^2} = 0 \quad \Rightarrow \quad T(x) = T_1 + \frac{T_2 - T_1}{L} x
$$

   5.2 Radiation Heat Transfer

 Stefan-Boltzmann law :

$$
q = \varepsilon \sigma (T^4 - T_{\infty}^4)
$$

where:

- $\varepsilon$ = Surface emissivity
- $\sigma = 5.67 \times 10^{-8}$ W/(m²·K⁴) (Stefan-Boltzmann constant)

 Radiative equilibrium in RTP :

$$
\rho c_p \frac{dT}{dt} = \frac{\alpha P_{\text{lamp}} - \varepsilon \sigma A (T^4 - T_{\text{chamber}}^4)}{V}
$$

   5.3 Dopant Activation Kinetics

 Solid solubility limit :

$$
C_{\text{max}}(T) = C_0 \exp\left(-\frac{E_s}{k_B T}\right)
$$

 Activation fraction :

$$
f_{\text{active}} = 1 - \exp(-k_a t)
$$

where $k_a$ follows Arrhenius behavior.



  6. Statistical Process Control

   6.1 Control Chart Mathematics

 Shewhart X-bar chart limits :

$$
UCL = \bar{\bar{X}} + A_2 \bar{R}
$$

$$
LCL = \bar{\bar{X}} - A_2 \bar{R}
$$

where $A_2$ is a tabulated constant based on subgroup size.

 EWMA (Exponentially Weighted Moving Average) :

$$
Z_t = \lambda X_t + (1 - \lambda) Z_{t-1}
$$

 EWMA control limits :

$$
UCL/LCL = \mu_0 \pm L \sigma \sqrt{\frac{\lambda}{2-\lambda}\left[1 - (1-\lambda)^{2t}\right]}
$$

   6.2 Process Capability Indices

| Index | Formula | Interpretation |
|-------|---------|----------------|
| $C_p$ | $\dfrac{USL - LSL}{6\sigma}$ | Potential capability |
| $C_{pk}$ | $\min\left(\dfrac{USL - \mu}{3\sigma}, \dfrac{\mu - LSL}{3\sigma}\right)$ | Actual capability |
| $C_{pm}$ | $\dfrac{USL - LSL}{6\sqrt{\sigma^2 + (\mu - T)^2}}$ | Capability with target |

 Six Sigma relationship :

$$
\text{DPMO} = 10^6 \cdot \left[1 - \Phi\left(\frac{USL - \mu}{\sigma}\right) + \Phi\left(\frac{LSL - \mu}{\sigma}\right)\right]
$$

   6.3 Design of Experiments

 General linear model :

$$
Y = \beta_0 + \sum_{i=1}^{k} \beta_i X_i + \sum_{i<j} \beta_{ij} X_i X_j + \sum_{i=1}^{k} \beta_{ii} X_i^2 + \varepsilon
$$

 Response Surface (2nd order) :

$$
\hat{y} = b_0 + \sum_{i=1}^{k} b_i x_i + \sum_{i=1}^{k} b_{ii} x_i^2 + \sum_{i<j} b_{ij} x_i x_j
$$



  7. Yield Modeling

   7.1 Poisson Yield Model

For  random defects :

$$
Y = e^{-AD}
$$

where:

- $A$ = Die area (cm²)
- $D$ = Defect density (defects/cm²)

   7.2 Negative Binomial Model

For  clustered defects :

$$
Y = \left(1 + \frac{AD}{\alpha}\right)^{-\alpha}
$$

where $\alpha$ is the clustering parameter:

- $\alpha \to \infty$: Approaches Poisson (random defects)
- $\alpha \to 0$: Highly clustered defects

   7.3 Murphy's Yield Model

$$
Y = \left(\frac{1 - e^{-AD}}{AD}\right)^2
$$

   7.4 Integrated Yield

 Total yield  combining multiple mechanisms:

$$
Y_{\text{total}} = Y_{\text{random}} \cdot Y_{\text{systematic}} \cdot Y_{\text{parametric}}
$$

$$
Y_{\text{total}} = e^{-AD} \cdot \prod_{i} (1 - p_{\text{sys},i}) \cdot \Phi\left(\frac{\mu_{\text{param}} - \text{spec}}{\sigma_{\text{param}}}\right)
$$



  8. Reliability Mathematics

   8.1 Electromigration

 Black's Equation :

$$
\text{MTTF} = A \cdot j^{-n} \cdot \exp\left(\frac{E_a}{k_B T}\right)
$$

where:

- $A$ = Material/geometry constant
- $j$ = Current density (A/cm²)
- $n$ = Current density exponent (typically 1–2)
- $E_a$ = Activation energy (~0.7–0.9 eV for Cu)

   8.2 Time-Dependent Dielectric Breakdown

 Weibull distribution :

$$
F(t) = 1 - \exp\left[-\left(\frac{t}{\eta}\right)^\beta\right]
$$

 Area scaling :

$$
\eta_1 = \eta_0 \cdot \left(\frac{A_0}{A_1}\right)^{1/\beta}
$$

   8.3 Hot Carrier Degradation

 Power law degradation :

$$
\Delta V_{th}(t) = A \cdot t^n
$$

 Lifetime criterion :

$$
\tau = \tau_0 \cdot \exp\left(\frac{B}{I_{sub}/I_d}\right)
$$

   8.4 Arrhenius Acceleration

$$
AF = \frac{t_{\text{use}}}{t_{\text{stress}}} = \exp\left[\frac{E_a}{k_B}\left(\frac{1}{T_{\text{use}}} - \frac{1}{T_{\text{stress}}}\right)\right]
$$



  9. Device Physics (TCAD)

   9.1 Fundamental Equations

 Poisson's equation :

$$
\nabla \cdot (\varepsilon \nabla \psi) = -q(p - n + N_D^+ - N_A^-)
$$

 Electron continuity :

$$
\frac{\partial n}{\partial t} = \frac{1}{q} \nabla \cdot \mathbf{J}_n + G - R
$$

 Hole continuity :

$$
\frac{\partial p}{\partial t} = -\frac{1}{q} \nabla \cdot \mathbf{J}_p + G - R
$$

   9.2 Drift-Diffusion Currents

$$
\mathbf{J}_n = q n \mu_n \mathbf{E} + q D_n \nabla n = q n \mu_n \nabla E_{Fn}
$$

$$
\mathbf{J}_p = q p \mu_p \mathbf{E} - q D_p \nabla p = q p \mu_p \nabla E_{Fp}
$$

 Einstein relation :

$$
\frac{D_n}{\mu_n} = \frac{D_p}{\mu_p} = \frac{k_B T}{q}
$$

   9.3 MOSFET Current Models

 Long-channel (gradual channel) :

$$
I_D = \mu_n C_{ox} \frac{W}{L} \left[(V_{GS} - V_{th})V_{DS} - \frac{V_{DS}^2}{2}\right]
$$

 Saturation current :

$$
I_{D,sat} = \frac{1}{2} \mu_n C_{ox} \frac{W}{L} (V_{GS} - V_{th})^2
$$

 Velocity saturation :

$$
I_{D,sat} = W C_{ox} v_{sat} (V_{GS} - V_{th})
$$

   9.4 Quantum Corrections

 Density gradient model :

$$
n = N_c \exp\left(\frac{E_{Fn} - E_c + \Lambda_n}{k_B T}\right)
$$

where the quantum potential:

$$
\Lambda_n = -\frac{\hbar^2}{6 m_n^*} \frac{\nabla^2 \sqrt{n}}{\sqrt{n}}
$$



  10. Metrology Mathematics

   10.1 Spectroscopic Ellipsometry

 Measured parameters :

$$
\rho = \frac{r_p}{r_s} = \tan(\Psi) e^{i\Delta}
$$

 Fresnel reflection coefficients  for a thin film:

$$
r_{p,s} = \frac{r_{01} + r_{12} e^{-2i\beta}}{1 + r_{01} r_{12} e^{-2i\beta}}
$$

where the phase thickness:

$$
\beta = \frac{2\pi d}{\lambda} \sqrt{n_1^2 - n_0^2 \sin^2 \theta_0}
$$

   10.2 Scatterometry / OCD

 Rigorous Coupled-Wave Analysis (RCWA) :

The electromagnetic field is expanded in Fourier series:

$$
E_y(x,z) = \sum_{m=-M}^{M} S_m(z) e^{i k_{xm} x}
$$

Solving the coupled wave equations:

$$
\frac{d^2 S_m}{dz^2} = \sum_{m'} A_{mm'} S_{m'}
$$

   10.3 Overlay Metrology

 Higher-order distortion model :

$$
\Delta x = a_0 + a_1 x + a_2 y + a_3 xy + a_4 x^2 + a_5 y^2 + \ldots
$$

$$
\Delta y = b_0 + b_1 x + b_2 y + b_3 xy + b_4 x^2 + b_5 y^2 + \ldots
$$

 Least squares fitting :

$$
\min_{\mathbf{a}, \mathbf{b}} \sum_{i=1}^{N} \left[(\Delta x_i - \hat{\Delta x}_i)^2 + (\Delta y_i - \hat{\Delta y}_i)^2\right]
$$



  11. Computational Challenges

   11.1 Multi-Scale Nature

| Scale | Size Range | Mathematical Approach |
|-------|------------|----------------------|
| Atomic | 0.1–1 nm | Quantum mechanics, MD |
| Feature | 1–100 nm | Continuum PDEs, Monte Carlo |
| Die | 1–30 mm | Finite element, finite difference |
| Wafer | 300 mm | Reduced-order models |

   11.2 Key Computational Methods

 Finite Element Method (FEM) :

$$
\int_\Omega \nabla \phi \cdot \nabla v \, d\Omega = \int_\Omega f v \, d\Omega \quad \forall v \in V_h
$$

 Monte Carlo  for ion implantation:

$$
P(\theta) = \frac{d\sigma}{d\Omega} \propto \left[\frac{Z_1 Z_2 e^2}{4 E \sin^2(\theta/2)}\right]^2
$$

 Level set reinitialization :

$$
\frac{\partial \phi}{\partial \tau} = \text{sign}(\phi_0)(1 - |\nabla \phi|)
$$



  12. Emerging Mathematical Frontiers

   12.1 Machine Learning Applications

 Virtual metrology :

$$
\hat{y} = f_{\theta}(\mathbf{x}_{\text{sensor}}) = \text{NN}(\mathbf{x}; W_1, W_2, \ldots, W_L)
$$

 Defect classification  via convolutional neural networks:

$$
P(\text{class} | \text{image}) = \text{softmax}(W \cdot \text{CNN}(\text{image}) + b)
$$

   12.2 Stochastic Variability

 Random Dopant Fluctuation (RDF) :

$$
\sigma_{V_{th}} \propto \frac{1}{\sqrt{W \cdot L}} \cdot \sqrt{N_A \cdot t_{depl}}
$$

 Line Width Roughness (LWR) :

$$
\sigma_{CD} = \sqrt{\sigma_{LER,L}^2 + \sigma_{LER,R}^2}
$$

   12.3 Directed Self-Assembly

 Block copolymer free energy :

$$
F = \int \left[\frac{\kappa}{2}|\nabla \phi|^2 + f_{\text{local}}(\phi)\right] dV
$$

 Cahn-Hilliard dynamics :

$$
\frac{\partial \phi}{\partial t} = M \nabla^2 \left(\frac{\delta F}{\delta \phi}\right)
$$


  Appendix: Key Physical Constants

| Constant | Symbol | Value |
|----------|--------|-------|
| Elementary charge | $e$ | $1.602 \times 10^{-19}$ C |
| Boltzmann constant | $k_B$ | $8.617 \times 10^{-5}$ eV/K |
| Planck constant | $h$ | $6.626 \times 10^{-34}$ J·s |
| Vacuum permittivity | $\varepsilon_0$ | $8.854 \times 10^{-12}$ F/m |
| Electron mass | $m_e$ | $9.109 \times 10^{-31}$ kg |
| Silicon bandgap (300K) | $E_g$ | 1.12 eV |
| Thermal voltage (300K) | $k_B T/q$ | 25.9 mV |