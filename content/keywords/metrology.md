Metrology is the science of measurement. It is the backbone of semiconductor manufacturing. The industry axiom states:

"You can't control what you can't measure."

At advanced technology nodes, transistor features are measured in nanometers, with tolerances often at sub-nanometer scales. Since a silicon atom has a diameter of approximately $d_{Si} \approx 0.235 \text{ nm}$, we are literally measuring structures only tens of atoms across.

Core Functions of Semiconductor Metrology

- Characterization: Quantifying material properties, film thicknesses, and structural dimensions
- Process Monitoring: Tracking process stability and detecting drift over time
- Process Control: Enabling feedback and feed-forward control loops
- Defect Detection: Identifying yield-limiting defects before they propagate
- Specification Validation: Ensuring devices meet design and reliability specifications

Economic Significance

Metrology equipment represents approximately 10–15% of total fab equipment capital expenditure. The return on investment is substantial:

$$
\text{Yield Impact} = f(\text{Defect Detection Rate}, \text{Process Control Precision})
$$

A single advanced logic wafer can be worth $10,000 or more, making early defect detection economically critical.



Critical Dimension (CD) Metrology

Critical Dimension metrology measures the physical dimensions of patterned features. At the $N_{\text{nm}}$ technology node, typical CD targets include:

$$
\text{CD}_{\text{target}} \pm \Delta \text{CD}_{3\sigma}
$$

where $\Delta \text{CD}_{3\sigma}$ represents the three-sigma process variation, typically $< 10\%$ of the nominal CD.

CD-SEM (Critical Dimension Scanning Electron Microscopy)

CD-SEM uses a focused electron beam to image features with resolution approaching the nanometer scale.

Operating Principle:

The electron beam interacts with the sample surface, generating secondary electrons (SE) with yield:

$$
\delta = \frac{I_{SE}}{I_{beam}}
$$

where:
- $\delta$ = secondary electron yield
- $I_{SE}$ = secondary electron current
- $I_{beam}$ = primary beam current

Key Specifications:

| Parameter | Typical Value |
|-----------|---------------|
| Resolution | $\sim 1 \text{ nm}$ |
| Beam Energy | $300 \text{ eV} - 1 \text{ keV}$ |
| Throughput | $20-40 \text{ wafers/hour}$ |
| Measurement Precision | $< 0.5 \text{ nm } (3\sigma)$ |

Advantages:

- High spatial resolution for top-down imaging
- Direct visualization of feature edges
- Established infrastructure and methodology

Limitations:

- Sample charging effects in dielectric materials
- Limited information on 3D structure
- Potential beam-induced shrinkage in resist

Optical Critical Dimension (OCD) / Scatterometry

OCD uses the diffraction of light from periodic structures to extract dimensional information.

Physical Basis:

When broadband light illuminates a grating structure, the reflected spectrum depends on the grating parameters. The reflectance $R(\lambda)$ is modeled using rigorous coupled-wave analysis (RCWA):

$$
R(\lambda) = f(\text{CD}, h, \theta_{sw}, n(\lambda), k(\lambda))
$$

where:
- $\lambda$ = wavelength
- $\text{CD}$ = critical dimension (width)
- $h$ = feature height
- $\theta_{sw}$ = sidewall angle
- $n(\lambda), k(\lambda)$ = optical constants

Model-Based Measurement:

The measurement process involves:

1. Collect spectrum: Measure $R_{\text{meas}}(\lambda)$
2. Generate library: Compute $R_{\text{model}}(\lambda)$ for parameter variations
3. Regression fit: Minimize cost function

$$
\chi^2 = \sum_{\lambda} \left[ \frac{R_{\text{meas}}(\lambda) - R_{\text{model}}(\lambda)}{\sigma(\lambda)} \right]^2
$$

Extracted Parameters (Typical FinFET):

- Fin CD: $7 \pm 0.3 \text{ nm}$
- Fin height: $45 \pm 0.5 \text{ nm}$
- Sidewall angle: $88° \pm 0.5°$
- Pitch: $28 \text{ nm (fixed)}$

Advantages:

- High throughput (non-destructive, fast)
- Simultaneous multi-parameter extraction
- Excellent precision for in-line control

Limitations:

- Requires periodic structures (gratings)
- Model accuracy limits measurement accuracy
- Correlation between parameters can cause ambiguity

Atomic Force Microscopy (AFM)

AFM uses a physical probe to trace surface topography with sub-nanometer vertical resolution.

Tip-Sample Interaction:

The force between the AFM tip and sample follows:

$$
F(z) = -\frac{HR}{6z^2} + \frac{4}{3}E^*\sqrt{R}\delta^{3/2}
$$

where:
- $H$ = Hamaker constant
- $R$ = tip radius
- $z$ = tip-sample separation
- $E^*$ = effective modulus
- $\delta$ = indentation depth

Specifications:

| Parameter | Value |
|-----------|-------|
| Vertical Resolution | $< 0.1 \text{ nm}$ |
| Lateral Resolution | $\sim 1-10 \text{ nm}$ (tip-dependent) |
| Throughput | Low (offline use) |
| Field of View | $\sim 1-100 \text{ μm}$ |

CD-SAXS (Small Angle X-ray Scattering)

An emerging technique for 3D structure characterization using X-ray diffraction.

Scattering Intensity:

$$
I(q) = \left| \int \rho(\mathbf{r}) e^{i\mathbf{q} \cdot \mathbf{r}} d^3r \right|^2
$$

where:
- $q = \frac{4\pi}{\lambda}\sin\theta$ = scattering vector magnitude
- $\rho(\mathbf{r})$ = electron density distribution


Key Advantage: Can probe buried structures non-destructively—critical for GAA/nanosheet architectures.



Film Metrology

Thin film characterization is essential for controlling deposition processes.

Spectroscopic Ellipsometry

Ellipsometry measures the change in polarization state of light upon reflection.

Fundamental Equation:

$$
\frac{r_p}{r_s} = \tan(\Psi) \cdot e^{i\Delta}
$$

where:
- $r_p, r_s$ = complex reflection coefficients for p- and s-polarization
- $\Psi$ = amplitude ratio
- $\Delta$ = phase difference

Film Thickness Extraction:

For a thin film on substrate, the reflection coefficients depend on:

$$
r_{123} = \frac{r_{12} + r_{23}e^{-2i\beta}}{1 + r_{12}r_{23}e^{-2i\beta}}
$$

where the phase thickness is:

$$
\beta = \frac{2\pi}{\lambda} n_f d \cos\theta_f
$$

- $n_f$ = film refractive index
- $d$ = film thickness
- $\theta_f$ = angle of refraction in film

Precision:

$$
\sigma_d < 0.01 \text{ nm} \quad \text{(sub-angstrom)}
$$

X-ray Reflectivity (XRR)

XRR measures the intensity of X-rays reflected at grazing incidence.

Reflectivity Curve:

The reflectivity $R(q_z)$ shows oscillations (Kiessig fringes) with period:

$$
\Delta q_z = \frac{2\pi}{d}
$$

From which film thickness $d$ is directly extracted.

Measurable Parameters:

- Film thickness: $1 - 100 \text{ nm}$
- Interface roughness: $\sigma_{rms}$
- Film density: $\rho$

3.3 Four-Point Probe / Sheet Resistance

For conductive films, sheet resistance $R_s$ is measured and related to resistivity:

$$
R_s = \frac{\rho}{t}
$$

where:
- $R_s$ = sheet resistance $(\Omega/\square)$
- $\rho$ = bulk resistivity $(\Omega \cdot \text{cm})$
- $t$ = film thickness $(\text{cm})$

Measurement Configuration:

$$
R_s = \frac{\pi}{\ln 2} \cdot \frac{V}{I} \cdot CF
$$

where $CF$ is a correction factor for sample geometry.



Overlay Metrology

Overlay measures the alignment accuracy between lithography layers.

Overlay Budget

At advanced nodes, the overlay budget is extremely tight:

$$
\text{OVL}_{3\sigma} < 2-3 \text{ nm}
$$

The total overlay is a root-sum-square of multiple contributors:

$$
\text{OVL}_{\text{total}} = \sqrt{\text{OVL}_{\text{tool}}^2 + \text{OVL}_{\text{process}}^2 + \text{OVL}_{\text{metrology}}^2}
$$

Diffraction-Based Overlay (DBO)

DBO measures overlay from the asymmetry in diffraction from specially designed targets.

Target Design:

Overlay targets consist of upper and lower gratings with programmed offsets $\pm d$:

$$
\text{Intensity Asymmetry} = I_{+d} - I_{-d} \propto \text{OVL}
$$

Calculation:

$$
\text{OVL} = \frac{d \cdot (I_{+d} - I_{-d})}{I_{+d} + I_{-d}}
$$

Precision:

$$
\sigma_{\text{OVL}} < 0.2 \text{ nm}
$$

Image-Based Overlay (IBO)

Traditional approach using optical imaging of box-in-box or frame-in-frame targets:

$$
\text{OVL}_x = \frac{(L_1 - R_1) - (L_2 - R_2)}{2}
$$

where $L$ and $R$ denote left and right edge positions of inner and outer frames.



Defect Inspection

Defect inspection identifies yield-limiting defects across the wafer.

Optical Inspection

Detection Principle:

Defects scatter light differently than the surrounding pattern. The signal-to-noise ratio determines detectability:

$$
\text{SNR} = \frac{I_{\text{defect}} - I_{\text{background}}}{\sigma_{\text{noise}}}
$$

Detection Modes:

- Brightfield: Collects specularly reflected light; sensitive to pattern defects
- Darkfield: Collects scattered light; sensitive to particles and surface defects

Die-to-Die Comparison:

$$
\text{Defect Signal} = |I_{\text{die}_1}(x,y) - I_{\text{die}_2}(x,y)| > \text{Threshold}
$$

Electron Beam Inspection

E-beam inspection offers higher resolution but lower throughput:

| Technique | Resolution | Throughput |
|-----------|-----------|------------|
| Optical | $\sim 20-30 \text{ nm}$ | High |
| E-beam | $\sim 1-5 \text{ nm}$ | Low |

Voltage Contrast Imaging:

Electrically floating or shorted structures appear with different brightness:

$$
V_{\text{surface}} \rightarrow \delta(V) \rightarrow I_{SE}
$$

This enables detection of electrical defects (opens/shorts) invisible to optical inspection.

Defect Density and Yield

Defect density $D_0$ directly impacts die yield $Y$:

Poisson Model:

$$
Y = e^{-D_0 \cdot A}
$$

Murphy's Model:

$$
Y = \left( \frac{1 - e^{-D_0 \cdot A}}{D_0 \cdot A} \right)^2
$$

where:
- $D_0$ = defect density (defects/cm²)
- $A$ = die area (cm²)



Composition and Dopant Analysis

SIMS (Secondary Ion Mass Spectrometry)

SIMS provides depth profiles of dopant and impurity concentrations with extreme sensitivity.

Sputtering Process:

Primary ion beam (Cs⁺ or O₂⁺) sputters the surface, ejecting secondary ions for mass analysis:

$$
\text{Sputtering Yield} = Y_s = \frac{\text{atoms removed}}{\text{incident ion}}
$$

Detection Limits:

$$
C_{\min} \sim 10^{14} - 10^{16} \text{ atoms/cm}^3 \quad (\text{ppb - ppm})
$$

Depth Resolution:

$$
\Delta z \sim 1-2 \text{ nm}
$$

XPS (X-ray Photoelectron Spectroscopy)

XPS measures surface composition and chemical bonding states.

Photoelectric Effect:

$$
E_B = h\nu - E_K - \phi
$$

where:
- $E_B$ = binding energy (element-specific)
- $h\nu$ = X-ray photon energy
- $E_K$ = kinetic energy of photoelectron
- $\phi$ = work function

Information Depth:

$$
d \approx 3\lambda \approx 5-10 \text{ nm}
$$

where $\lambda$ is the electron inelastic mean free path.



Advanced Process Control (APC)

Metrology data enables closed-loop process control.

Feedback Control

After measuring the output of process step $n$, adjust the recipe for step $n$ on subsequent lots:

$$
\text{Recipe}_{n+1} = \text{Recipe}_n + K_p \cdot (y_{\text{target}} - y_{\text{measured}})
$$

where $K_p$ is the proportional gain.

Feed-Forward Control

Measure incoming wafer state and adjust downstream process:

$$
\text{Etch Time} = \frac{t_{\text{film,incoming}} - t_{\text{target}}}{\text{Etch Rate}} + t_{\text{nominal}}
$$

Run-to-Run (R2R) Control

EWMA (Exponentially Weighted Moving Average) controller:

$$
\hat{y}_{n+1} = \lambda \cdot y_n + (1-\lambda) \cdot \hat{y}_n
$$

$$
u_{n+1} = u_n + \frac{1}{G}(y_{\text{target}} - \hat{y}_{n+1})
$$

where:
- $\lambda$ = smoothing factor $(0 < \lambda \leq 1)$
- $G$ = process gain
- $u$ = control input (recipe parameter)

Virtual Metrology

Predict metrology results from tool sensor data using machine learning:

$$
\hat{y} = f_{\text{ML}}(x_1, x_2, ..., x_n)
$$

where $x_i$ are equipment sensor readings (temperature, pressure, RF power, etc.).

Model Validation:

$$
R^2 = 1 - \frac{\sum(y_i - \hat{y}_i)^2}{\sum(y_i - \bar{y})^2}
$$

Target: $R^2 > 0.9$ for production deployment.



Measurement Uncertainty Analysis

At advanced nodes, measurement uncertainty (MU) consumes a significant fraction of the specification.

Uncertainty Budget

Total measurement uncertainty (combined standard uncertainty):

$$
u_c = \sqrt{u_{\text{precision}}^2 + u_{\text{accuracy}}^2 + u_{\text{TMU}}^2}
$$

where:
- $u_{\text{precision}}$ = repeatability component
- $u_{\text{accuracy}}$ = systematic error component
- $u_{\text{TMU}}$ = tool matching uncertainty

Precision-to-Tolerance Ratio (P/T)

$$
\frac{P}{T} = \frac{6\sigma_{\text{measurement}}}{\text{USL} - \text{LSL}}
$$

Acceptance Criteria:

| P/T Ratio | Classification |
|-----------|----------------|
| $< 10\%$ | Excellent |
| $10-30\%$ | Acceptable |
| $> 30\%$ | Unacceptable |

Gauge R&R

$$
\sigma_{\text{total}}^2 = \sigma_{\text{part}}^2 + \sigma_{\text{repeatability}}^2 + \sigma_{\text{reproducibility}}^2
$$

$$
\%\text{GRR} = \frac{\sigma_{\text{GRR}}}{\sigma_{\text{total}}} \times 100\%
$$


Challenges at Advanced Nodes (≤5nm)

3D Architectures

FinFET Parameters:

- Fin width: $w_{\text{fin}} \approx 5-7 \text{ nm}$
- Fin height: $h_{\text{fin}} \approx 40-50 \text{ nm}$
- Fin pitch: $p \approx 25-30 \text{ nm}$
- Aspect ratio: $\text{AR} = h/w \approx 7-10$

Gate-All-Around (GAA) / Nanosheet:

Multiple stacked horizontal channels require measurement of:

- Nanosheet width and thickness
- Inter-sheet spacing
- Vertical alignment
- Inner spacer dimensions

EUV-Specific Challenges

EUV lithography introduces stochastic effects from photon shot noise:

$$
\sigma_{\text{LER}}^2 \propto \frac{1}{\bar{N}_{\text{photons}}}
$$

New defect types require advanced inspection:

- Stochastic printing failures
- Mask 3D effects
- Pellicle-related defects

Buried Features

Multi-layer stacks obscure underlying structures:

$$
I_{\text{signal}} \propto e^{-\mu \cdot d}
$$

X-ray and electron tomography techniques are becoming necessary.



Key Industry Players

| Company | Primary Strengths |
|---------|-------------------|
| KLA | Inspection, overlay, CD-SEM, film metrology |
| ASML | Overlay (YieldStar), computational lithography |
| Applied Materials | E-beam inspection, integrated metrology |
| Onto Innovation | Film metrology, overlay, advanced packaging |
| Nova | OCD/scatterometry, 3D metrology |
| Hitachi High-Tech | CD-SEM |
| Thermo Fisher | TEM, FIB for failure analysis |



Future Directions

AI/ML Integration

- Virtual metrology with deep learning models
- Automated defect classification (ADC)
- Predictive maintenance and yield prediction

Hybrid Metrology

Combining multiple techniques for improved accuracy:

$$
\text{Result}_{\text{hybrid}} = \sum_i w_i \cdot \text{Result}_i \quad \text{where} \quad \sum_i w_i = 1
$$

Weights $w_i$ determined by uncertainty of each technique.

X-ray Metrology Expansion

- CD-SAXS for 3D CD measurement
- X-ray tomography for non-destructive 3D imaging
- Lab-based and synchrotron sources

In-Situ Metrology

Real-time measurement inside process chambers:

$$
\text{Control Signal} = K \cdot [S_{\text{target}} - S_{\text{real-time}}(t)]
$$

Enables true real-time process control.



12. Summary

Semiconductor metrology is the essential enabler of modern chip manufacturing. Key takeaways:

1. Measurement enables control: Process control precision is fundamentally limited by metrology capability

2. Multiple techniques required: No single technique addresses all measurement needs; hybrid approaches are increasingly important

3. Uncertainty matters: At advanced nodes, measurement uncertainty is a significant fraction of the tolerance budget

4. 3D is the future: Complex architectures (FinFET, GAA, 3D NAND) demand new measurement approaches

5. Data integration: Virtual metrology and AI/ML are transforming how metrology data is utilized

The formula for semiconductor manufacturing success:

$$
\boxed{\text{Yield} = f\left(\text{Process Control} \cdot \text{Defect Detection}\right) \rightarrow \text{Enabled by Metrology}}
$$



Quick Reference Formulas

Film Thickness (Ellipsometry)

$$
d = \frac{\lambda}{4\pi n_f \cos\theta_f} \cdot \Delta\phi
$$

Sheet Resistance

$$
R_s = 4.532 \cdot \frac{V}{I} \quad \text{(four-point probe, semi-infinite sample)}
$$

Overlay from DBO

$$
\text{OVL} = \frac{d}{2} \cdot \frac{A_{+d} - A_{-d}}{A_{+d} + A_{-d}}
$$

Defect-Limited Yield

$$
Y = \frac{1}{(1 + D_0 \cdot A)^{\alpha}} \quad \text{(negative binomial)}
$$

Cp and Cpk

$$
C_p = \frac{\text{USL} - \text{LSL}}{6\sigma} \quad ; \quad C_{pk} = \min\left(\frac{\text{USL} - \mu}{3\sigma}, \frac{\mu - \text{LSL}}{3\sigma}\right)
$$