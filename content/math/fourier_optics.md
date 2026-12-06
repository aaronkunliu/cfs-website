  Fourier Optics



   1. The Physical System

Modern photolithography projects a pattern from a photomask through a reduction lens onto a photoresist-coated silicon wafer.

 System Components: 

-  Illumination source:  Excimer laser (ArF 193 nm) or EUV (13.5 nm)
-  Condenser optics:  Shapes and homogenizes illumination
-  Photomask/reticle:  Contains circuit pattern (typically 4× magnification)
-  Projection optics:  High-NA lens system (NA up to 1.35 with immersion)
-  Wafer stage:  Sub-nanometer positioning accuracy

 Operating Regimes: 

- Deep Ultraviolet (DUV): $\lambda = 193 \text{ nm}$, $NA \leq 1.35$ (immersion)
- Extreme Ultraviolet (EUV): $\lambda = 13.5 \text{ nm}$, $NA = 0.33$ (current) to $0.55$ (High-NA)



   2. Fundamental Mathematical Framework

    2.1 Scalar Diffraction Theory

The foundation is the  Helmholtz equation  governing monochromatic wave propagation:

$$
\left( \nabla^2 + k^2 \right) E(\mathbf{r}) = 0
$$

where:

- $k = \frac{2\pi n}{\lambda}$ is the wavenumber
- $n$ is the refractive index of the medium
- $\lambda$ is the vacuum wavelength

    2.2 The Mask as a Complex Transmission Function

The photomask is characterized by a complex-valued transmission function:

$$
m(x, y) = |m(x, y)| \cdot e^{i\phi(x, y)}
$$

 Mask Types: 

-  Binary mask: 
  - Clear regions: $m = 1$
  - Chrome regions: $m = 0$

-  Alternating Phase-Shift Mask (Alt-PSM): 
  - Shifter regions: $m = e^{i\pi} = -1$
  - Non-shifter regions: $m = 1$

-  Attenuated Phase-Shift Mask (Att-PSM): 
  - Background: $m = \sqrt{T} \cdot e^{i\pi}$ where $T \approx 0.06$ (6% transmission)
  - Features: $m = 1$

    2.3 Fourier Transform Conventions

We use the following convention for 2D Fourier transforms:

$$
\tilde{m}(f_x, f_y) = \mathcal{F}\{m(x,y)\} = \iint_{-\infty}^{\infty} m(x, y) \, e^{-i 2\pi (f_x x + f_y y)} \, dx \, dy
$$

$$
m(x, y) = \mathcal{F}^{-1}\{\tilde{m}(f_x, f_y)\} = \iint_{-\infty}^{\infty} \tilde{m}(f_x, f_y) \, e^{i 2\pi (f_x x + f_y y)} \, df_x \, df_y
$$



   3. Image Formation: Coherent Case

For  coherent illumination , the optical system is linear in the electric field amplitude.

    3.1 Transfer Function Approach

The image field is given by convolution:

$$
E_{\text{image}}(x, y) = h(x, y) * m(x, y)
$$

In the frequency domain:

$$
\tilde{E}_{\text{image}}(f_x, f_y) = H(f_x, f_y) \cdot \tilde{m}(f_x, f_y)
$$

where:

- $h(x, y)$ is the  Point Spread Function (PSF) 
- $H(f_x, f_y) = \mathcal{F}\{h(x, y)\}$ is the  Coherent Transfer Function (CTF) 

    3.2 Ideal Pupil Function

For a circular aperture with numerical aperture $NA$:

$$
H(f_x, f_y) = 
\begin{cases} 
1 & \text{if } \sqrt{f_x^2 + f_y^2} \leq \dfrac{NA}{\lambda} \\[10pt]
0 & \text{otherwise}
\end{cases}
$$

The cutoff spatial frequency is:

$$
f_{\text{cutoff}} = \frac{NA}{\lambda}
$$

    3.3 Image Intensity

The intensity at the wafer (what the photoresist responds to):

$$
I(x, y) = |E_{\text{image}}(x, y)|^2
$$

>  Note:  This squaring operation makes the system  nonlinear  in the mask transmission—a key challenge in lithography simulation and optimization.



   4. Abbe's Diffraction Theory

    4.1 Diffraction from Periodic Structures

For a mask with periodic features at pitch $p$, diffraction produces discrete orders at angles:

$$
\sin\theta_n = \frac{n\lambda}{p}, \quad n = 0, \pm 1, \pm 2, \ldots
$$

    4.2 Order Capture by the Lens

Only diffraction orders within the numerical aperture contribute to the image:

$$
n_{\text{max}} = \left\lfloor \frac{p \cdot NA}{\lambda} \right\rfloor
$$

    4.3 Resolution Limits

 Minimum resolvable pitch  (requiring at least 0th and ±1st orders):

-  Coherent illumination: 

$$
p_{\text{min}} = \frac{\lambda}{NA}
$$

-  Incoherent illumination (Rayleigh criterion): 

$$
p_{\text{min}} = \frac{\lambda}{2 \cdot NA}
$$

-  General form: 

$$
p_{\text{min}} = k_1 \frac{\lambda}{NA}
$$

where $k_1$ is the  process factor :

| Technology Node | Typical $k_1$ |
|-----------------|---------------|
| Conventional    | 0.6 - 0.8     |
| OPC/RET         | 0.4 - 0.5     |
| Aggressive SMO  | 0.28 - 0.35   |



   5. Partially Coherent Imaging: Hopkins Formulation

    5.1 Partial Coherence Parameter

Real lithography systems use  partially coherent  illumination, characterized by:

$$
\sigma = \frac{NA_{\text{condenser}}}{NA_{\text{projection}}}
$$

- $\sigma \to 0$: Coherent imaging
- $\sigma \to \infty$: Incoherent imaging
- $\sigma \approx 0.3 - 0.9$: Typical lithography

    5.2 Image Intensity Formula

The image intensity is a  bilinear  functional of the mask spectrum:

$$
I(x, y) = \int\!\!\!\int\!\!\!\int\!\!\!\int TCC(f_1, g_1, f_2, g_2) \cdot \tilde{m}(f_1, g_1) \cdot \tilde{m}^*(f_2, g_2) \cdot e^{i 2\pi [(f_1 - f_2)x + (g_1 - g_2)y]} \, df_1 \, dg_1 \, df_2 \, dg_2
$$

    5.3 Transmission Cross-Coefficient (TCC)

The  TCC  encodes the combined effect of source and projection optics:

$$
TCC(f_1, g_1, f_2, g_2) = \iint J(f, g) \cdot H(f + f_1, g + g_1) \cdot H^*(f + f_2, g + g_2) \, df \, dg
$$

where:

- $J(f, g)$ is the  effective source  angular distribution (normalized intensity)
- $H(f, g)$ is the  pupil function  of the projection optics

    5.4 Physical Interpretation

The TCC measures the  mutual coherence  between two spatial frequency components $(f_1, g_1)$ and $(f_2, g_2)$ after propagation through the optical system.

 Properties of the TCC: 

- Hermitian: $TCC(f_1, g_1, f_2, g_2) = TCC^*(f_2, g_2, f_1, g_1)$
- Positive semi-definite
- Reduces to $|H|^2$ on diagonal for coherent case
- 4-dimensional → computationally expensive



   6. Computational Methods: SOCS Decomposition

    6.1 Sum of Coherent Systems (SOCS)

The 4D TCC makes direct computation prohibitive.  SOCS  exploits the Hermitian structure via eigendecomposition:

$$
TCC(f_1, g_1, f_2, g_2) = \sum_{k=1}^{K} \lambda_k \, \phi_k(f_1, g_1) \, \phi_k^*(f_2, g_2)
$$

where:

- $\lambda_k$ are eigenvalues (real, non-negative, ordered: $\lambda_1 \geq \lambda_2 \geq \ldots$)
- $\phi_k(f, g)$ are orthonormal eigenfunctions (coherent kernels)

    6.2 Image Computation

The image becomes a  sum of coherent images :

$$
I(x, y) = \sum_{k=1}^{K} \lambda_k \left| h_k(x, y) * m(x, y) \right|^2
$$

where $h_k(x, y) = \mathcal{F}^{-1}\{\phi_k(f, g)\}$.

    6.3 Computational Complexity

-  Direct TCC:  $O(N^4)$ operations
-  SOCS with FFT:  $O(K \cdot N^2 \log N)$ operations

 Eigenvalue decay:  Typically 10–50 kernels capture >99% of the optical energy, making SOCS highly efficient.

    6.4 Algorithm Summary


┌─────────────────────────────────────────────────────────────┐
│              SOCS Image Computation Algorithm               │
├─────────────────────────────────────────────────────────────┤
│  Step 1 │ Compute TCC matrix for discrete frequency grid    │
├─────────┼───────────────────────────────────────────────────┤
│  Step 2 │ Eigendecomposition: TCC = Σ λₖ φₖ φₖ*             │
├─────────┼───────────────────────────────────────────────────┤
│  Step 3 │ Truncate to K significant eigenvalues             │
├─────────┼───────────────────────────────────────────────────┤
│  Step 4 │ For each kernel k:                                │
│         │   • Compute hₖ = IFFT(φₖ)                         │
│         │   • Convolution via FFT: hₖ * m                   │
│         │   • Square the magnitude                          │
│         │   • Weight by λₖ                                  │
├─────────┼───────────────────────────────────────────────────┤
│  Step 5 │ Sum all weighted contributions → I(x,y)           │
└─────────┴───────────────────────────────────────────────────┘




   7. Aberrations and Zernike Polynomials

    7.1 Aberrated Pupil Function

Real lenses have aberrations described by wavefront error $W(\rho, \theta)$:

$$
H(\rho, \theta) = P(\rho) \cdot e^{i \frac{2\pi}{\lambda} W(\rho, \theta)}
$$

where:

- $P(\rho)$ is the pupil aperture function (1 inside, 0 outside)
- $(\rho, \theta)$ are normalized polar coordinates in the pupil
- $W$ is the wavefront error in length units

    7.2 Zernike Polynomial Expansion

The wavefront is expanded in  Zernike polynomials :

$$
W(\rho, \theta) = \sum_{n=0}^{\infty} \sum_{m=-n}^{n} Z_n^m \cdot R_n^{|m|}(\rho) \cdot \Theta_m(\theta)
$$

where:

- $R_n^{|m|}(\rho)$ are radial polynomials
- $\Theta_m(\theta) = \cos(m\theta)$ for $m \geq 0$, $\sin(|m|\theta)$ for $m < 0$
- $Z_n^m$ are Zernike coefficients (in nm or waves)

    7.3 Key Aberrations in Lithography

| Fringe Index | Name | Polynomial | Effect |
|--------------|------|------------|--------|
| $Z_1$ | Piston | $1$ | Global phase (no effect on intensity) |
| $Z_2, Z_3$ | Tilt | $\rho \cos\theta$, $\rho \sin\theta$ | Image shift |
| $Z_4$ | Defocus | $2\rho^2 - 1$ | Through-focus behavior |
| $Z_5, Z_6$ | Astigmatism | $\rho^2 \cos 2\theta$, $\rho^2 \sin 2\theta$ | Orientation-dependent focus |
| $Z_7, Z_8$ | Coma | $(3\rho^3 - 2\rho) \cos\theta$ | Pattern placement, asymmetry |
| $Z_9$ | Spherical | $6\rho^4 - 6\rho^2 + 1$ | Pitch-dependent best focus |
| $Z_{10}, Z_{11}$ | Trefoil | $\rho^3 \cos 3\theta$ | Three-fold symmetric distortion |

    7.4 Defocus Model

Defocus is particularly important. For a defocus distance $\delta z$:

$$
W_{\text{defocus}}(\rho) = \frac{1}{2} \cdot NA^2 \cdot \delta z \cdot \rho^2
$$

The Rayleigh depth of focus:

$$
DOF = \pm \frac{\lambda}{2 \cdot NA^2}
$$



   8. Rigorous Electromagnetic Modeling

    8.1 Limitations of Scalar/Kirchhoff Theory

The  thin mask approximation  (Kirchhoff) assumes:

- Mask is infinitely thin
- Fields are decoupled between mask and propagation
- No polarization effects

This fails when feature sizes approach the wavelength.

    8.2 Rigorous Coupled-Wave Analysis (RCWA)

For  periodic structures , fields are expanded in Floquet modes:

$$
\mathbf{E}(x, z) = \sum_{n=-N}^{N} \mathbf{E}_n(z) \, e^{i k_{x,n} x}
$$

where:

$$
k_{x,n} = k_{x,0} + n \cdot \frac{2\pi}{p}
$$

    8.3 Layer-by-Layer Propagation

Within each layer with permittivity $\varepsilon(x)$, the coupled-mode equations:

$$
\frac{d^2 E_{y,n}}{dz^2} = \sum_m \left[ k_{x,n}^2 \delta_{nm} - k_0^2 \varepsilon_{n-m} \right] E_{y,m}
$$

for TE polarization, where $\varepsilon_{n-m}$ are Fourier coefficients of the permittivity profile.

    8.4 FDTD Method

The  Finite-Difference Time-Domain  method solves Maxwell's equations directly:

$$
\frac{\partial \mathbf{E}}{\partial t} = \frac{1}{\varepsilon} \nabla \times \mathbf{H}
$$

$$
\frac{\partial \mathbf{H}}{\partial t} = -\frac{1}{\mu} \nabla \times \mathbf{E}
$$

Discretized on a Yee grid with spatial step $\Delta x$ and time step $\Delta t$ satisfying the Courant condition:

$$
\Delta t \leq \frac{\Delta x}{c \sqrt{d}}
$$

where $d$ is the dimensionality.

    8.5 3D Mask Effects

 Important 3D phenomena: 

-  Mask topography:  Absorber thickness ~50-70 nm for DUV, ~60 nm for EUV
-  Shadowing:  Oblique illumination angles cause asymmetric edge effects
-  Waveguiding:  Features act as waveguides, affecting near-field distribution
-  Phase errors:  Finite absorber height introduces pattern-dependent phase shifts



   9. Vector High-NA Effects

    9.1 Breakdown of Scalar Theory

At $NA > 0.8$, scalar diffraction theory becomes inaccurate. Key effects:

-  Polarization-dependent transmission  at interfaces
-  Non-negligible $E_z$ component  in the image
-  Fresnel reflection losses  at high angles

    9.2 Vector Image Formation

The electric field has three components:

$$
\mathbf{E}_{\text{image}} = E_x \hat{x} + E_y \hat{y} + E_z \hat{z}
$$

The intensity sums all contributions:

$$
I = |E_x|^2 + |E_y|^2 + |E_z|^2
$$

    9.3 Polarization Effects

 Transverse Electric (TE, s-polarization): 

- Electric field perpendicular to plane of incidence
- Full contrast maintained at all angles

 Transverse Magnetic (TM, p-polarization): 

- Electric field in plane of incidence
- Contrast degrades as:

$$
\text{contrast}_{\text{TM}} \propto \cos^2 \theta
$$

    9.4 Immersion Lithography

Using water immersion ($n_{\text{water}} = 1.44$ at 193 nm):

$$
\lambda_{\text{eff}} = \frac{\lambda_0}{n_{\text{immersion}}} = \frac{193 \text{ nm}}{1.44} \approx 134 \text{ nm}
$$

Numerical aperture can exceed unity ( hyper-NA ):

$$
NA = n \sin\theta_{\text{max}} \leq n_{\text{immersion}} \approx 1.35
$$



   10. Resolution Enhancement: Inverse Problems

    10.1 Off-Axis Illumination (OAI)

Instead of conventional (on-axis) illumination, shaped sources optimize diffraction order placement.

 Dipole Illumination  for dense lines at pitch $p$:

$$
f_{\text{dipole}} = \pm \frac{\lambda}{2p}
$$

This places the 0th and ±1st orders symmetrically at the pupil edge, maximizing:

- Image contrast
- Depth of focus
- Exposure latitude

 Common Source Shapes: 

-  Annular:  Ring-shaped, good for mixed pitches
-  Dipole:  Two spots, optimal for lines in one orientation
-  Quadrupole:  Four spots, for lines in both X and Y
-  Freeform:  Pixel-based, optimized per design

    10.2 Phase-Shift Masks

 Alternating PSM: 

Adjacent features have 180° phase difference:

$$
m(x) = 
\begin{cases}
+1 & \text{for } 0 < x < p/2 \\
-1 & \text{for } p/2 < x < p
\end{cases}
$$

The Fourier series contains only  odd harmonics , effectively doubling spatial frequency content:

$$
\tilde{m}(f) = \sum_{n \text{ odd}} \frac{2}{i\pi n} \delta\left(f - \frac{n}{p}\right)
$$

    10.3 Optical Proximity Correction (OPC)

 Forward problem:  Given mask $m$, compute image $I$.

 Inverse problem:  Given target $I_{\text{target}}$, find mask $m$.

 Rule-based OPC: 

- Pre-computed corrections based on feature context
- Fast but limited accuracy

 Model-based OPC: 

- Iterative simulation and correction
- Adjusts edge segments to minimize error

    10.4 Inverse Lithography Technology (ILT)

Treats the mask as a continuous optimization variable:

$$
\min_m \left\| I(m) - I_{\text{target}} \right\|^2 + \lambda_1 R_{\text{MRC}}(m) + \lambda_2 R_{\text{curv}}(m)
$$

 Regularization terms: 

- $R_{\text{MRC}}$: Mask rule check penalty (minimum feature size, spacing)
- $R_{\text{curv}}$: Curvature penalty for smooth contours
- $R_{\text{SRAF}}$: Sub-resolution assist feature guidance

 Gradient computation: 

$$
\frac{\partial \mathcal{L}}{\partial m} = 2 \, \text{Re}\left\{ \sum_k \lambda_k \, h_k^* * \left[ (h_k * m) \cdot (I - I_{\text{target}}) \right] \right\} + \nabla R(m)
$$

    10.5 Source-Mask Optimization (SMO)

Jointly optimize source $J$ and mask $m$:

$$
\min_{J, m} \sum_{\text{focus, dose}} \| I(J, m; f, E) - I_{\text{target}} \|^2
$$

subject to:

- Source smoothness and realizability
- Mask manufacturability constraints
- Process window requirements

 Alternating optimization algorithm: 


┌─────────────────────────────────────────────────────────────┐
│           Source-Mask Optimization (SMO) Algorithm          │
├─────────────────────────────────────────────────────────────┤
│  INIT   │ Initialize source J and mask m                    │
├─────────┼───────────────────────────────────────────────────┤
│  LOOP   │ Repeat until convergence:                         │
│         │   ├─ Fix J → Optimize mask m (ILT step)           │
│         │   ├─ Fix m → Optimize source J                    │
│         │   └─ Evaluate process window metrics              │
├─────────┼───────────────────────────────────────────────────┤
│  FINAL  │ Apply mask fracturing and verification            │
└─────────┴───────────────────────────────────────────────────┘




   11. Photoresist Modeling

    11.1 Dill Exposure Model

The photoactive compound (PAC) concentration $M(x, y, z, t)$ evolves during exposure:

$$
\frac{\partial M}{\partial t} = -C \cdot I(x, y, z) \cdot M
$$

The local absorption coefficient depends on bleaching:

$$
\alpha(z) = A \cdot M(z) + B
$$

Light intensity attenuates through the film:

$$
\frac{\partial I}{\partial z} = -\alpha(z) \cdot I(z)
$$

 Dill Parameters: 

| Parameter | Meaning | Typical Range |
|-----------|---------|---------------|
| $A$ | Bleachable absorption | 0.2 - 1.0 μm⁻¹ |
| $B$ | Non-bleachable absorption | 0.01 - 0.1 μm⁻¹ |
| $C$ | Exposure rate constant | 0.01 - 0.1 cm²/mJ |

    11.2 Standing Wave Effects

Reflection from the substrate creates interference:

$$
I(z) = I_0 \left| 1 + r_{\text{substrate}} \cdot e^{i 2 k n_r z} \right|^2
$$

 Standing wave period: 

$$
\Lambda = \frac{\lambda}{2 n_{\text{resist}}} \approx 55 \text{ nm (for 193 nm, } n_r = 1.7\text{)}
$$

    11.3 Post-Exposure Bake (PEB) Diffusion

PEB causes acid diffusion, smoothing standing waves:

$$
\frac{\partial M}{\partial t} = D \nabla^2 M - k_{\text{amp}} \cdot M \cdot H
$$

where:

- $D$ is the diffusion coefficient (~10-50 nm²/s)
- $H$ is the acid concentration
- $k_{\text{amp}}$ is the amplification rate for chemically amplified resists

    11.4 Development Model

 Mack model  for development rate:

$$
R(M) = R_{\text{max}} \frac{(a+1)(1-M)^n}{a + (1-M)^n} + R_{\text{min}}
$$

where:

- $R_{\text{max}}$: Maximum development rate (fully exposed)
- $R_{\text{min}}$: Minimum rate (unexposed)
- $n$: Contrast parameter
- $a$: Inhibition parameter

    11.5 Lumped Parameter Model

For computational efficiency, a lumped dose-to-clear threshold:

$$
E(x, y) = \int_0^{d} I(x, y, z) \cdot \alpha(z) \cdot e^{-\int_0^z \alpha(z') dz'} dz
$$

Pattern forms where effective dose exceeds threshold:

$$
\text{Developed} \iff E(x, y) > E_{\text{threshold}}
$$



   12. Stochastic Effects and Fundamental Limits

    12.1 Photon Shot Noise

For $N$ photons per resolution element:

$$
\sigma_{\text{relative}} = \frac{\sqrt{N}}{N} = \frac{1}{\sqrt{N}}
$$

 Photon counts per pixel (typical): 

| Wavelength | Photon Energy | Photons/mJ/nm² |
|------------|---------------|----------------|
| 193 nm (DUV) | 6.4 eV | ~$10^6$ |
| 13.5 nm (EUV) | 92 eV | ~$7 \times 10^4$ |

EUV has ~14× fewer photons per unit energy, amplifying stochastic effects.

    12.2 Line Edge Roughness (LER)

 Power Spectral Density model: 

$$
PSD(f) = \frac{\sigma_{\text{LER}}^2 \cdot \xi}{1 + (2\pi f \xi)^{2\alpha}}
$$

where:

- $\sigma_{\text{LER}}$: RMS roughness (~1-3 nm for advanced nodes)
- $\xi$: Correlation length (~10-50 nm)
- $\alpha$: High-frequency roll-off exponent (~0.5)

    12.3 Stochastic Defects

At sub-10nm nodes, stochastic effects cause:

-  Micro-bridges:  Unintended connections between features
-  Line breaks:  Opens in nominally continuous lines
-  Missing contacts:  Holes that fail to print

 Defect probability  scales as:

$$
P_{\text{defect}} \propto \exp\left( -\frac{(\Delta E)^2}{2\sigma^2} \right)
$$

where $\Delta E$ is the energy margin and $\sigma$ is the stochastic variation.

    12.4 Monte Carlo Resist Simulation

Stochastic models track individual events:

1.  Photon absorption:  Poisson process with rate $\alpha \cdot I$
2.  Acid generation:  Quantum yield per photon (~1-2)
3.  Acid diffusion:  Random walk with step size $\sqrt{2D\Delta t}$
4.  Deprotection:  Probability based on local acid concentration
5.  Development:  Kinetic Monte Carlo with rate $R(M)$



   13. EUV-Specific Considerations

    13.1 Fundamental Differences

At $\lambda = 13.5$ nm:

-  All materials absorb:  No transmissive optics possible
-  Reflective multilayer mirrors:  Mo/Si stacks with ~70% reflectivity
-  Vacuum operation:  Required for EUV transmission
-  Mask is reflective:  40+ bilayer pairs, absorber on top
-  6° chief ray angle:  Causes shadowing asymmetries

    13.2 Multilayer Mirror Reflectivity

The reflectance from a multilayer stack:

$$
R = \left| \sum_{j=1}^{N} r_j \prod_{k=1}^{j-1} t_k^2 \, e^{i 2 k_0 d_k n_k \cos\theta_k} \right|^2
$$

 Mo/Si bilayer parameters: 

- Bilayer period: $d \approx 6.9$ nm
- Number of bilayers: ~40-50
- Peak reflectivity: ~65-70%
- Bandwidth: ~2% of center wavelength

    13.3 Mask 3D Effects in EUV

 Shadowing:  The 6° angle causes asymmetric illumination of absorber edges:

$$
\text{Shadow length} = h_{\text{absorber}} \cdot \tan(6°) \approx 6 \text{ nm}
$$

 Best focus shift  between horizontal and vertical features:

$$
\Delta f_{H-V} \approx \frac{h_{\text{absorber}} \cdot \tan^2(6°)}{2}
$$

    13.4 Flare

Scattered light from mirror roughness creates a background "flare":

$$
I_{\text{total}}(x, y) = I_{\text{aerial}}(x, y) + F \cdot \bar{I}
$$

where:

- $F$ is the flare fraction (~1-5%)
- $\bar{I}$ is the average intensity in the field

 Impact:  Reduces contrast, especially for isolated features.

    13.5 High-NA EUV

Next-generation High-NA EUV ($NA = 0.55$):

-  Anamorphic optics:  4× demagnification in X, 8× in Y
-  Resolution:  Target half-pitch ~8 nm
-  Challenges:  Increased polarization effects, tighter aberration tolerances



   14. Mathematical Toolkit

| Domain | Key Mathematics | Application |
|--------|-----------------|-------------|
| Wave propagation | Helmholtz equation, Fourier transforms | Field propagation from mask to wafer |
| Coherent imaging | Linear systems, convolution | Simple imaging model |
| Partial coherence | Bilinear forms, TCC, eigendecomposition | Realistic imaging simulation |
| Aberrations | Zernike polynomials, pupil phase | Lens characterization, tolerancing |
| Rigorous EM | Maxwell solvers (FDTD, RCWA, FEM) | Mask 3D effects, polarization |
| High NA | Vector diffraction, polarization Jones calculus | Immersion and EUV lithography |
| Inverse problems | Nonlinear optimization, regularization | OPC, ILT, SMO |
| Photoresist | Coupled PDEs (reaction-diffusion) | Pattern formation modeling |
| Stochastic | Poisson statistics, Monte Carlo | LER, defect prediction |
| Multilayer optics | Transfer matrix method, Fresnel equations | EUV mirror and mask design |