Lithography and Optics


  1. Fundamental Resolution Limits

The foundational constraint in optical lithography comes from diffraction physics.

   1.1 The Rayleigh Criterion

The minimum resolvable feature size is given by:

$$
R = k_1 \frac{\lambda}{NA}
$$

Where:

- $R$ = minimum resolvable feature size (nm)
- $k_1$ = process factor (theoretically $\geq 0.25$, practically $0.3 - 0.4$)
- $\lambda$ = wavelength of light (nm)
- $NA$ = numerical aperture of the optical system

   1.2 Numerical Aperture

The numerical aperture is defined as:

$$
NA = n \sin(\theta)
$$

Where:

- $n$ = refractive index of the medium (1.0 for air, 1.44 for water at 193 nm)
- $\theta$ = half-angle of the maximum cone of light entering the lens

   1.3 Depth of Focus

$$
DOF = k_2 \frac{\lambda}{NA^2}
$$

 Key Tradeoff : Increasing $NA$ improves resolution but reduces depth of focus—a critical constraint in manufacturing.

   1.4 Lithography Technology Evolution

| Technology | Wavelength | Typical NA | Min Feature |
|------------|------------|------------|-------------|
| g-line | 436 nm | 0.4 | ~500 nm |
| i-line | 365 nm | 0.6 | ~350 nm |
| KrF (DUV) | 248 nm | 0.8 | ~180 nm |
| ArF (DUV) | 193 nm | 0.93 | ~65 nm |
| ArF Immersion | 193 nm (eff. ~134 nm) | 1.35 | ~38 nm |
| EUV | 13.5 nm | 0.33 | ~13 nm |
| High-NA EUV | 13.5 nm | 0.55 | ~8 nm |



  2. Aerial Image Formation: The Hopkins Formulation

The aerial image—light intensity distribution at the wafer plane—is fundamentally a  partial coherence diffraction problem .

   2.1 Transmission Cross-Coefficient (TCC)

For a partially coherent system, image intensity is:

$$
I(x,y) = \iint\!\!\iint TCC(f_1, g_1, f_2, g_2) \cdot \tilde{O}(f_1, g_1) \cdot \tilde{O}^*(f_2, g_2) \cdot e^{2\pi i[(f_1-f_2)x + (g_1-g_2)y]} \, df_1 \, dg_1 \, df_2 \, dg_2
$$

Where:

- $\tilde{O}(f,g)$ = Fourier transform of the mask transmission function
- $\tilde{O}^*(f,g)$ = complex conjugate of the mask spectrum
- $(f, g)$ = spatial frequency coordinates

   2.2 TCC Definition

The TCC encapsulates the entire optical system:

$$
TCC(f_1, g_1, f_2, g_2) = \iint J(f,g) \cdot H(f+f_1, g+g_1) \cdot H^*(f+f_2, g+g_2) \, df \, dg
$$

Where:

- $J(f,g)$ = effective source (illumination) distribution
- $H(f,g)$ = pupil function of projection optics
- $H^*(f,g)$ = complex conjugate of the pupil function

   2.3 Coherence Parameter

$$
\sigma = \frac{NA_{illumination}}{NA_{projection}}
$$

 Limiting Cases: 

-  Coherent imaging  ($\sigma \to 0$):
  $$
  I = |h \otimes o|^2
  $$
  Intensity is the squared magnitude of convolved fields.

-  Incoherent imaging  ($\sigma \to \infty$):
  $$
  I = |h|^2 \otimes |o|^2
  $$
  Intensity is the convolution of intensity distributions.

-  Partial coherence  ($\sigma \approx 0.3 - 0.9$): Used in practice to balance resolution and image quality.

   2.4 Key Relationships

- $h(x,y)$ = point spread function (PSF) = $\mathcal{F}^{-1}\{H(f,g)\}$
- $o(x,y)$ = object (mask) transmission function
- $\otimes$ = convolution operator



  3. Vector Diffraction Theory (High-NA Regime)

When $NA > 0.6$, scalar diffraction theory breaks down. Polarization and non-paraxial effects become critical.

   3.1 Electric Field as Vector

The field must be decomposed into vector components:

$$
\vec{E}(x,y,z) = \iint \vec{E}_0(f,g) \cdot e^{2\pi i(fx + gy + \gamma z)} \, df \, dg
$$

Where the propagation constant is:

$$
\gamma = \sqrt{\left(\frac{n}{\lambda}\right)^2 - f^2 - g^2}
$$

   3.2 Intensity with Polarization

$$
I = |E_x|^2 + |E_y|^2 + |E_z|^2
$$

 Physical Significance: 

- At high NA, the $E_z$ component becomes significant
- $E_z$ doesn't effectively expose photoresist but contributes to background
- This is why  polarization control  (azimuthal, tangential) matters at leading edge

   3.3 Richards-Wolf Vector Diffraction Integral

For a high-NA focusing system:

$$
\vec{E}(\rho, \phi, z) = -\frac{ikf}{2} \int_0^{\theta_{max}} \int_0^{2\pi} \vec{a}(\theta, \phi') \cdot \sqrt{\cos\theta} \cdot e^{ik[z\cos\theta + \rho\sin\theta\cos(\phi-\phi')]} \sin\theta \, d\theta \, d\phi'
$$

Where:

- $k = 2\pi/\lambda$ = wave number
- $f$ = focal length
- $\vec{a}(\theta, \phi')$ = polarization vector
- $\sqrt{\cos\theta}$ = apodization factor from energy conservation
- $\theta_{max}$ = maximum collection angle

   3.4 Polarization Effects at High NA

| Polarization Type | Characteristic | Application |
|-------------------|----------------|-------------|
| TE (s-polarization) | $\vec{E} \perp$ plane of incidence | Better contrast for H lines |
| TM (p-polarization) | $\vec{E} \parallel$ plane of incidence | Better contrast for V lines |
| Azimuthal | Tangent to pupil circles | 2D contact holes |
| Radial | Radial from pupil center | Special applications |



  4. Aberration Modeling: Zernike Polynomials

Real optical systems deviate from ideal imaging. Wavefront aberrations are mathematically expressed using Zernike polynomials.

   4.1 Zernike Expansion

$$
W(\rho, \theta) = \sum_{n,m} Z_{nm} \cdot R_n^{|m|}(\rho) \cdot 
\begin{cases} 
\cos(m\theta) & m \geq 0 \\
\sin(|m|\theta) & m < 0 
\end{cases}
$$

Where:

- $W(\rho, \theta)$ = wavefront aberration in waves
- $Z_{nm}$ = Zernike coefficient (magnitude of aberration)
- $R_n^{|m|}(\rho)$ = radial polynomial
- $\rho$ = normalized pupil radius ($0 \leq \rho \leq 1$)
- $\theta$ = azimuthal angle

   4.2 Radial Polynomials

$$
R_n^m(\rho) = \sum_{s=0}^{(n-m)/2} \frac{(-1)^s (n-s)!}{s! \left(\frac{n+m}{2}-s\right)! \left(\frac{n-m}{2}-s\right)!} \rho^{n-2s}
$$

   4.3 Key Aberrations and Their Effects

| Zernike Term | Name | Mathematical Form | Effect on Imaging |
|--------------|------|-------------------|-------------------|
| $Z_4$ | Defocus | $2\rho^2 - 1$ | Symmetric blur, CD through focus |
| $Z_5$ | Astigmatism 0° | $\rho^2 \cos(2\theta)$ | H/V CD difference |
| $Z_6$ | Astigmatism 45° | $\rho^2 \sin(2\theta)$ | Diagonal asymmetry |
| $Z_7$ | Coma X | $(3\rho^3 - 2\rho)\cos\theta$ | Pattern placement shift (X) |
| $Z_8$ | Coma Y | $(3\rho^3 - 2\rho)\sin\theta$ | Pattern placement shift (Y) |
| $Z_9$ | Spherical | $6\rho^4 - 6\rho^2 + 1$ | Focus-dependent CD, isofocal shift |
| $Z_{10}$ | Trefoil X | $\rho^3 \cos(3\theta)$ | 3-fold symmetric distortion |
| $Z_{11}$ | Trefoil Y | $\rho^3 \sin(3\theta)$ | 3-fold symmetric distortion |

   4.4 Aberrated Pupil Function

$$
H(\rho, \theta) = P(\rho) \cdot e^{i \cdot 2\pi W(\rho, \theta)/\lambda}
$$

Where:

- $P(\rho)$ = aperture function (1 inside pupil, 0 outside)
- The exponential term introduces phase errors



  5. Mask Modeling

   5.1 Thin Mask (Kirchhoff) Approximation

For features significantly larger than wavelength:

$$
O(x,y) = t(x,y) \cdot e^{i\phi(x,y)}
$$

Where:

- $t(x,y)$ = amplitude transmission ($0 \leq t \leq 1$)
- $\phi(x,y)$ = phase shift (radians)

 Mask Types: 

-  Binary mask : $t = 0$ or $1$, $\phi = 0$
-  Attenuated PSM : $t \approx 0.06$ (6%), $\phi = \pi$ in absorber regions
-  Alternating PSM : $t = 1$, $\phi = 0$ or $\pi$ alternating

   5.2 Rigorous Electromagnetic Simulation

For EUV and advanced DUV where features approach wavelength, solve Maxwell's equations.

   5.2.1 RCWA (Rigorous Coupled-Wave Analysis)

For periodic structures, expand fields in Fourier series:

$$
\vec{E}(x,z) = \sum_n E_n(z) \cdot e^{i(k_x + nK)x}
$$

Where:

- $K = 2\pi/\Lambda$ = grating vector
- $\Lambda$ = grating period
- $n$ = diffraction order

 Process: 

1. Divide structure into layers
2. Solve eigenvalue problem in each layer
3. Match boundary conditions at interfaces
4. Extract transmission/reflection coefficients

   5.2.2 FDTD (Finite-Difference Time-Domain)

Discretize Maxwell's equations on a Yee grid:

$$
\frac{\partial E_x}{\partial t} = \frac{1}{\epsilon}\left(\frac{\partial H_z}{\partial y} - \frac{\partial H_y}{\partial z}\right)
$$

$$
\frac{\partial H_x}{\partial t} = \frac{1}{\mu}\left(\frac{\partial E_y}{\partial z} - \frac{\partial E_z}{\partial y}\right)
$$

 Stability Condition (Courant): 

$$
\Delta t \leq \frac{1}{c\sqrt{\frac{1}{\Delta x^2} + \frac{1}{\Delta y^2} + \frac{1}{\Delta z^2}}}
$$

   5.3 Mask 3D Effects in EUV

At 6° chief ray angle with 40–60 nm absorber height:

-  Shadowing : Asymmetric intensity distribution between +/- features
-  Phase effects : Multilayer reflection phase varies with position
-  Best Focus Shift : Orientation-dependent (H vs V lines)



  6. Photoresist Modeling

   6.1 Exposure: Dill's ABC Model

Light absorption in photoresist follows Beer-Lambert with bleaching:

 Absorption equation: 

$$
\frac{\partial I}{\partial z} = -\alpha(M) \cdot I
$$

 Absorption coefficient: 

$$
\alpha = A \cdot M + B
$$

 Photoactive compound (PAC) bleaching: 

$$
\frac{\partial M}{\partial t} = -C \cdot I \cdot M
$$

Where:

- $I$ = light intensity (mW/cm²)
- $M$ = normalized PAC concentration ($0 \leq M \leq 1$)
- $A$ = bleachable absorption coefficient (μm⁻¹)
- $B$ = non-bleachable absorption coefficient (μm⁻¹)
- $C$ = exposure rate constant (cm²/mJ)
- $z$ = depth into resist (μm)

 Dill Parameters  are measured experimentally for each resist system.

   6.2 Post-Exposure Bake (PEB): Reaction-Diffusion

For chemically amplified resists (CARs), acid-catalyzed deprotection occurs:

 Acid diffusion: 

$$
\frac{\partial h}{\partial t} = D_h \nabla^2 h
$$

 Deprotection reaction: 

$$
\frac{\partial m}{\partial t} = -k_{amp} \cdot h \cdot m \cdot e^{-E_a/RT}
$$

Where:

- $h$ = acid concentration (mol/L)
- $m$ = protected polymer fraction ($0 \leq m \leq 1$)
- $D_h$ = acid diffusivity (nm²/s)
- $k_{amp}$ = amplification rate constant
- $E_a$ = activation energy (kJ/mol)
- $R$ = gas constant
- $T$ = temperature (K)

 Acid Diffusion Length: 

$$
L_D = \sqrt{D_h \cdot t_{PEB}}
$$

This directly impacts  resolution  and  line edge roughness (LER) .

   6.3 Development: Enhanced Mack Model

Development rate as function of deprotected fraction:

$$
r = r_{max} \cdot \frac{(a+1)(1-m)^n}{a + (1-m)^n} + r_{min}
$$

Where:

- $r$ = development rate (nm/s)
- $r_{max}$ = maximum development rate (fully deprotected)
- $r_{min}$ = minimum development rate (unexposed resist)
- $a$ = selectivity parameter
- $n$ = contrast enhancement factor
- $m$ = protected polymer fraction

This  sigmoid-like response  creates the contrast needed for sharp pattern edges.



  7. Optical Proximity Correction (OPC)

OPC modifies mask geometry to compensate for optical and process distortions.

   7.1 Forward Problem

Given mask $M$, compute wafer image:

$$
I(x,y; M) = \text{Optical Model}(M) \rightarrow \text{Resist Model} \rightarrow CD(x,y)
$$

   7.2 Inverse Problem (Model-Based OPC)

Find mask $M$ that minimizes the cost function:

$$
\mathcal{L} = \sum_{i} w_i \left(I(x_i, y_i; M) - I_{target}\right)^2 + \lambda \cdot R(M)
$$

Where:

- First term: Image fidelity at edge placement evaluation points
- $w_i$ = weighting factor for point $i$
- $I_{target}$ = target intensity (typically 0.3 for resist threshold)
- $\lambda$ = regularization weight
- $R(M)$ = regularization for mask manufacturability:
  - Minimum feature size constraints
  - Minimum space constraints
  - Smoothness penalties

   7.3 Gradient Computation via Adjoint Method

Efficient gradient calculation:

$$
\frac{\partial \mathcal{L}}{\partial M} = \int \frac{\partial \mathcal{L}}{\partial I} \cdot \frac{\partial I}{\partial M} \, dx \, dy
$$

 Computational Complexity: 

- Direct method: $O(N)$ simulations for $N$ mask pixels
- Adjoint method: $O(1)$ simulations (single forward + single adjoint)

   7.4 Inverse Lithography Technology (ILT)

Pixel-based mask optimization using gradient descent:

$$
M^{(n+1)} = M^{(n)} - \eta \frac{\partial \mathcal{L}}{\partial M}
$$

Where $\eta$ = learning rate / step size.

 Characteristics: 

- Produces  curvilinear  or freeform mask shapes
- Theoretically optimal but challenging to manufacture
- Requires mask writing technology advances (VSB, multi-beam)

   7.5 OPC Feature Types

-  Serifs : Corner additions/subtractions for corner rounding correction
-  Hammerheads : Line end extensions for line end shortening
-  Assist features : Sub-resolution features to improve process window
-  Jogs : Edge modifications for CD control



  8. Source-Mask Optimization (SMO)

Joint optimization of illumination source and mask pattern.

   8.1 Optimization Formulation

$$
\min_{S, M} \mathcal{L}(S, M) = \sum_i \left(I(x_i, y_i; S, M) - I_{target}\right)^2 + \lambda_S R_S(S) + \lambda_M R_M(M)
$$

Where:

- $S$ = source intensity distribution on illumination pupil
- $R_S(S)$ = source regularization (smoothness, manufacturability)
- $R_M(M)$ = mask regularization

   8.2 Source Constraints

$$
S(f,g) \geq 0 \quad \text{(non-negativity)}
$$

$$
\iint S(f,g) \, df \, dg = P_{total} \quad \text{(power conservation)}
$$

   8.3 Alternating Optimization Algorithm


Initialize: S⁰, M⁰
For iteration k = 1, 2, ...
    1. Fix S^k, optimize M:  M^(k+1) = argmin_M L(S^k, M)  [OPC]
    2. Fix M^(k+1), optimize S:  S^(k+1) = argmin_S L(S, M^(k+1))  [Source Opt]
    3. Check convergence
End


   8.4 Common Illumination Shapes

-  Conventional : Circular, uniform fill
-  Annular : Ring illumination ($\sigma_{inner}$ to $\sigma_{outer}$)
-  Dipole : Two poles for 1D patterns (X-dipole, Y-dipole)
-  Quadrupole : Four poles for 2D patterns
-  Freeform/Pixelated : SMO-optimized arbitrary shapes



  9. Computational Acceleration: SOCS Decomposition

The TCC is a 4D function—computationally prohibitive for direct use.

   9.1 Sum of Coherent Systems (SOCS)

Eigenvalue decomposition of the bilinear TCC kernel:

$$
TCC(f_1, g_1, f_2, g_2) = \sum_{k=1}^{N} \lambda_k \phi_k(f_1, g_1) \phi_k^*(f_2, g_2)
$$

Where:

- $\lambda_k$ = eigenvalues (sorted by magnitude: $|\lambda_1| \geq |\lambda_2| \geq ...$)
- $\phi_k(f,g)$ = eigenfunctions (SOCS kernels)

   9.2 Aerial Image as Sum of Coherent Images

$$
I(x,y) = \sum_{k=1}^{N} \lambda_k \left| \mathcal{F}^{-1}\{\tilde{O} \cdot \phi_k\} \right|^2
$$

 Practical Implementation: 

- Typically 10–30 kernels capture >99% of imaging behavior
- Reduces computation by  orders of magnitude 
- Enables real-time OPC computation

   9.3 Truncation Error

$$
\epsilon = \frac{\sum_{k>N} |\lambda_k|}{\sum_{k=1}^{\infty} |\lambda_k|}
$$

Typical accuracy requirements: $\epsilon < 0.01$ (1% error).



  10. Stochastic Effects (EUV Regime)

At EUV wavelengths (13.5 nm), photon statistics become dominant.

   10.1 Photon Shot Noise

Number of photons absorbed in a resist volume:

$$
N = \frac{E \cdot A \cdot (1-R) \cdot \alpha \cdot t}{h\nu}
$$

Where:

- $E$ = exposure dose (mJ/cm²)
- $A$ = pixel area (nm²)
- $R$ = surface reflectivity
- $\alpha$ = absorption coefficient
- $t$ = resist thickness
- $h\nu$ = photon energy (91.8 eV for EUV)

 Statistical variation (Poisson): 

$$
\sigma_N = \sqrt{N}
$$

 Relative variation: 

$$
\frac{\sigma_N}{N} = \frac{1}{\sqrt{N}}
$$

   10.2 Line Edge Roughness (LER)

$$
LER_{3\sigma} \propto \sqrt{\frac{1}{\text{dose}} + L_D^2 + \text{resist chemistry terms}}
$$

 Contributing factors: 

- Photon shot noise
- Acid diffusion during PEB ($L_D$)
- Polymer size/dissolution stochastics
- Secondary electron blur

   10.3 Resolution-LER-Sensitivity (RLS) Tradeoff

The fundamental tradeoff in EUV resist:

$$
Z = \text{Resolution}^p \times LER^q \times \text{Sensitivity}^r
$$

You  cannot independently optimize  all three parameters.

   10.4 Stochastic Defectivity

Probability of local printing failure:

$$
P_{fail} = \Phi\left(\frac{CD_{target} - \mu_{CD}}{\sigma_{CD}}\right)
$$

Where $\Phi$ is the cumulative normal distribution function.

 Manufacturing Requirement: 

- For chips with $10^{10}$ features, need $P_{fail} < 10^{-12}$
- This requires extremely tight CD control ($\sigma_{CD} << CD_{target}$)



  11. Process Window Modeling

   11.1 Bossung Curves

CD vs. focus at various exposure doses. Mathematical form near the isofocal point:

$$
CD(E, F) = CD_0 + a_1(E - E_0) + a_2(F - F_0)^2 + a_3(E - E_0)(F - F_0)^2 + \mathcal{O}(3)
$$

Where:

- $E$ = exposure dose
- $F$ = focus position
- $E_0, F_0$ = nominal (optimal) values
- $a_i$ = sensitivity coefficients

   11.2 Isofocal Point

The focus value where CD is independent of dose:

$$
\left.\frac{\partial CD}{\partial E}\right|_{F=F_{isofocal}} = 0
$$

 Significance : Operating near isofocal maximizes process robustness.

   11.3 MEEF (Mask Error Enhancement Factor)

$$
MEEF = \frac{\partial CD_{wafer}}{\partial CD_{mask}} \times M
$$

Where $M$ = magnification (typically 4× reduction).

 Interpretation: 

- Ideal MEEF = 1
- Near resolution limits: MEEF can exceed 2–3
- High MEEF  amplifies  mask CD errors onto wafer

   11.4 Process Window Definition

$$
PW = \{(E, F) : |CD_i(E,F) - CD_{target}| < \Delta_{max} \; \forall \; i\}
$$

The  common process window  across all features determines manufacturing yield.

   11.5 Exposure Latitude (EL) and Depth of Focus (DOF)

$$
EL = \frac{E_{max} - E_{min}}{E_{nominal}} \times 100\%
$$

$$
DOF = F_{max} - F_{min}
$$

 Typical Requirements: 

- EL > 10%
- DOF > 100 nm (for DUV)
- DOF > 80 nm (for EUV)



  12. Mathematical Structures

   12.1 Equations

| Domain | Mathematical Framework | Key Equations |
|--------|------------------------|---------------|
| Image formation | Fourier optics, partial coherence | Hopkins TCC integral |
| High-NA effects | Vector diffraction, polarization | Richards-Wolf integral |
| Aberrations | Orthogonal polynomial expansion | Zernike decomposition |
| Mask electromagnetics | Maxwell's equations | RCWA eigenvalue, FDTD |
| Resist chemistry | Coupled PDEs | Dill ABC + reaction-diffusion |
| OPC/ILT | Inverse problems | Gradient descent, adjoint method |
| Source optimization | Constrained nonlinear programming | Alternating minimization |
| Stochastics | Poisson/Gaussian statistics | Shot noise, LER models |
| Metrology | Inverse scattering | RCWA library matching |

   12.2 Core Mathematical Tools

-  Fourier analysis : Transform domain representation of images and optical transfer
-  Partial differential equations : Diffusion, reaction kinetics, wave propagation
-  Linear algebra : TCC decomposition, SOCS, matrix methods
-  Optimization theory : Convex/non-convex optimization, regularization
-  Statistical mechanics : Photon statistics, stochastic processes
-  Electromagnetics : Maxwell's equations, boundary value problems
-  Numerical methods : FFT, finite differences, finite elements

   12.3 Computational Complexity

| Operation | Naive Complexity | Optimized |
|-----------|------------------|-----------|
| Aerial image (single point) | $O(N^4)$ | $O(N^2 \log N)$ via FFT |
| Full chip OPC | $O(10^{12})$ | $O(10^9)$ with SOCS + GPU |
| EMF mask simulation | $O(N^3)$ | $O(N^2)$ with RCWA |
| Resist 3D simulation | $O(N^3)$ | $O(N^2 \log N)$ multigrid |



  Constants:

| Constant | Symbol | Value |
|----------|--------|-------|
| Speed of light | $c$ | $2.998 \times 10^8$ m/s |
| Planck's constant | $h$ | $6.626 \times 10^{-34}$ J·s |
| EUV photon energy | $h\nu_{EUV}$ | 91.8 eV |
| ArF photon energy | $h\nu_{ArF}$ | 6.4 eV |
| Water refractive index (193 nm) | $n_{H_2O}$ | 1.44 |



  Formulas:

   Resolution

$$
R = k_1 \frac{\lambda}{NA}, \quad DOF = k_2 \frac{\lambda}{NA^2}
$$

   Aerial Image (SOCS)

$$
I(x,y) = \sum_k \lambda_k |O \otimes \phi_k|^2
$$

   Resist Exposure

$$
\frac{\partial M}{\partial t} = -CIM, \quad \alpha = AM + B
$$

   OPC Cost Function

$$
\mathcal{L} = \sum_i (I_i - I_{target})^2 + \lambda R(M)
$$

   Shot Noise

$$
\sigma_N = \sqrt{N}, \quad LER \propto 1/\sqrt{\text{dose}}
$$