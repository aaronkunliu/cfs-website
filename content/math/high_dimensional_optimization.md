  High-Dimensional Optimization & Mathematical Modeling

  



  1. Why Semiconductor Manufacturing Is Inherently High-Dimensional

A modern semiconductor fabrication process involves  500–1000+ sequential process steps , each with numerous controllable parameters.

   1.1 Process Parameters by Type

| Process Type | Example Parameters |
|--------------|-------------------|
|  Lithography  | Exposure dose, focus, NA, illumination shape, mask bias |
|  Etching  | RF power, pressure, gas flows (multiple), temperature, time |
|  Deposition (CVD/PVD/ALD)  | Temperature profile, precursor flows, chamber pressure, cycle times |
|  CMP  | Down force, platen speed, slurry flow, pad conditioning |
|  Ion Implantation  | Energy, dose, tilt angle, twist angle |

   1.2 Sources of High Dimensionality

-  Controllable recipe parameters : $d \sim 100\text{–}1000$ variables per process
-  Spatial variation : Non-uniformity across 300mm wafer surface
-  Tool-to-tool variation : Systematic differences between nominally identical equipment
-  Chamber-to-chamber variation : Within multi-chamber cluster tools
-  Temporal drift : Lot-to-lot and wafer-to-wafer variation over time
-  Incoming material variation : Wafer quality, film properties from previous steps

   1.3 Economic Constraints

- Each wafer costs  USD 1,000–USD 100,000+  depending on process stage
- Experiments take  hours to days  to complete
- Limited metrology (can only measure subset of properties at subset of locations)



  2. Core Mathematical Frameworks

   2.1 Response Surface Methodology (Classical)

The traditional approach uses  Design of Experiments (DOE)  to fit polynomial response surfaces.

 Second-order response surface model: 

$$
y = \beta_0 + \sum_{i=1}^{d} \beta_i x_i + \sum_{i=1}^{d} \beta_{ii} x_i^2 + \sum_{i<j} \beta_{ij} x_i x_j + \varepsilon
$$

Where:
- $y$ = response variable (e.g., yield, thickness, etch rate)
- $\beta_0$ = intercept
- $\beta_i$ = linear coefficients
- $\beta_{ii}$ = quadratic coefficients
- $\beta_{ij}$ = interaction coefficients
- $\varepsilon \sim \mathcal{N}(0, \sigma^2)$ = random error

 Limitations in high dimensions: 
- Number of parameters scales as $O(d^2)$
- Full factorial designs require $2^d$ experimental runs
- Completely infeasible for $d > 10$

 Partial solutions: 
- Fractional factorial designs (aliasing structure)
- Plackett-Burman designs (main effects only)
- Optimal designs (D-optimal, I-optimal, A-optimal)
- Central composite designs (CCD)
- Box-Behnken designs



   2.2 Gaussian Process (GP) Models / Kriging

GPs provide a flexible, non-parametric approach with built-in uncertainty quantification.

 GP Prior: 

$$
f(\mathbf{x}) \sim \mathcal{GP}\big(m(\mathbf{x}), \, k(\mathbf{x}, \mathbf{x}')\big)
$$

Where:
- $m(\mathbf{x})$ = mean function (often constant or linear)
- $k(\mathbf{x}, \mathbf{x}')$ = covariance kernel function

 Common Kernel Functions: 

-  Squared Exponential (RBF): 
  $$
  k(\mathbf{x}, \mathbf{x}') = \sigma_f^2 \exp\left(-\frac{\|\mathbf{x} - \mathbf{x}'\|^2}{2\ell^2}\right)
  $$

-  Matérn 5/2: 
  $$
  k(\mathbf{x}, \mathbf{x}') = \sigma_f^2 \left(1 + \frac{\sqrt{5}r}{\ell} + \frac{5r^2}{3\ell^2}\right) \exp\left(-\frac{\sqrt{5}r}{\ell}\right)
  $$
  where $r = \|\mathbf{x} - \mathbf{x}'\|$

-  Automatic Relevance Determination (ARD): 
  $$
  k(\mathbf{x}, \mathbf{x}') = \sigma_f^2 \exp\left(-\frac{1}{2}\sum_{i=1}^{d} \frac{(x_i - x_i')^2}{\ell_i^2}\right)
  $$

 Posterior Predictive Distribution: 

Given training data $\mathcal{D} = \{(\mathbf{x}_i, y_i)\}_{i=1}^{n}$:

$$
f(\mathbf{x}_*) \mid \mathcal{D} \sim \mathcal{N}\big(\mu(\mathbf{x}_*), \sigma^2(\mathbf{x}_*)\big)
$$

Where:
$$
\mu(\mathbf{x}_*) = \mathbf{k}_*^T (\mathbf{K} + \sigma_n^2 \mathbf{I})^{-1} \mathbf{y}
$$

$$
\sigma^2(\mathbf{x}_*) = k(\mathbf{x}_*, \mathbf{x}_*) - \mathbf{k}_*^T (\mathbf{K} + \sigma_n^2 \mathbf{I})^{-1} \mathbf{k}_*
$$

 High-Dimensional Challenges: 
- Covariance matrix inversion is $O(n^3)$
- Hyperparameter optimization becomes difficult with many length scales
- Data becomes increasingly sparse (curse of dimensionality)
- Kernel assumptions may not hold in high-d

 Scalable GP Methods: 
- Sparse GPs with inducing points (FITC, SVGP)
- Random Fourier features approximation
- Deep kernel learning (neural network + GP)
- Structured kernel interpolation (SKI)



   2.3 Bayesian Optimization (BO)

Critical for semiconductor optimization because  each experiment is expensive .

 Sequential Decision Rule: 

$$
\mathbf{x}_{n+1} = \arg\max_{\mathbf{x} \in \mathcal{X}} \, \alpha(\mathbf{x} \mid \mathcal{D}_n)
$$

Where $\alpha$ is the acquisition function.

 Common Acquisition Functions: 

-  Expected Improvement (EI): 
  $$
  \alpha_{\text{EI}}(\mathbf{x}) = \mathbb{E}\left[\max\big(f(\mathbf{x}) - f^+, 0\big)\right]
  $$
  
  Closed form:
  $$
  \alpha_{\text{EI}}(\mathbf{x}) = (\mu(\mathbf{x}) - f^+ - \xi)\Phi(Z) + \sigma(\mathbf{x})\phi(Z)
  $$
  where $Z = \frac{\mu(\mathbf{x}) - f^+ - \xi}{\sigma(\mathbf{x})}$

-  Upper Confidence Bound (UCB): 
  $$
  \alpha_{\text{UCB}}(\mathbf{x}) = \mu(\mathbf{x}) + \kappa \sigma(\mathbf{x})
  $$
  where $\kappa$ balances exploration vs. exploitation

-  Probability of Improvement (PI): 
  $$
  \alpha_{\text{PI}}(\mathbf{x}) = \Phi\left(\frac{\mu(\mathbf{x}) - f^+ - \xi}{\sigma(\mathbf{x})}\right)
  $$

-  Knowledge Gradient (KG): 
  $$
  \alpha_{\text{KG}}(\mathbf{x}) = \mathbb{E}\left[\max_{\mathbf{x}'} \mu_{n+1}(\mathbf{x}') - \max_{\mathbf{x}'} \mu_n(\mathbf{x}')\right]
  $$

 High-Dimensional Bayesian Optimization Methods: 

| Method | Key Idea | Reference |
|--------|----------|-----------|
|  REMBO  | Random linear embedding to low-d subspace | Wang et al. (2016) |
|  TuRBO  | Local trust regions that adapt based on success/failure | Eriksson et al. (2019) |
|  SAASBO  | Sparse axis-aligned subspace priors | Eriksson & Jankowiak (2021) |
|  ALEBO  | Adaptive linear embedding | Letham et al. (2020) |
|  LA-MCTS  | Latent action Monte Carlo tree search | Wang et al. (2020) |
|  CMA-ES + BO  | Hybrid evolutionary/Bayesian approach | Various |
|  BOHB  | Bayesian optimization + Hyperband for multi-fidelity | Falkner et al. (2018) |



   2.4 Dimensionality Reduction Techniques

The  effective dimensionality  is often much lower than nominal due to physical constraints and correlations.

 Active Subspaces: 

Compute the gradient outer product matrix:

$$
\mathbf{C} = \mathbb{E}\left[\nabla f(\mathbf{x}) \, \nabla f(\mathbf{x})^T\right] = \int \nabla f(\mathbf{x}) \nabla f(\mathbf{x})^T \, \rho(\mathbf{x}) \, d\mathbf{x}
$$

Eigendecomposition:
$$
\mathbf{C} = \mathbf{W} \boldsymbol{\Lambda} \mathbf{W}^T
$$

Partition eigenvectors:
$$
\mathbf{W} = [\mathbf{W}_1 \mid \mathbf{W}_2]
$$

where $\mathbf{W}_1$ spans the active subspace.

 Reduced model: 
$$
f(\mathbf{x}) \approx g(\mathbf{W}_1^T \mathbf{x})
$$

 Sensitivity Analysis Methods: 

-  Sobol Indices  (variance-based):
  $$
  S_i = \frac{\text{Var}_{X_i}\left[\mathbb{E}_{X_{\sim i}}(Y \mid X_i)\right]}{\text{Var}(Y)}
  $$
  
  Total effect index:
  $$
  S_{Ti} = \frac{\mathbb{E}_{X_{\sim i}}\left[\text{Var}_{X_i}(Y \mid X_{\sim i})\right]}{\text{Var}(Y)}
  $$

-  Morris Screening  (one-at-a-time):
  $$
  d_i(\mathbf{x}) = \frac{f(x_1, \ldots, x_i + \Delta, \ldots, x_d) - f(\mathbf{x})}{\Delta}
  $$
  
  Statistics: $\mu_i^* = \frac{1}{r}\sum_{j=1}^{r}|d_i^{(j)}|$, $\sigma_i$

-  SHAP Values  (from ML models):
  $$
  \phi_i = \sum_{S \subseteq N \setminus \{i\}} \frac{|S|!(|N|-|S|-1)!}{|N|!} \left[f(S \cup \{i\}) - f(S)\right]
  $$

 Nonlinear Dimensionality Reduction: 
- Variational Autoencoders (VAEs)
- t-SNE / UMAP for visualization
- Manifold learning (Isomap, LLE, Diffusion Maps)
- Kernel PCA



  3. Physics-Informed Modeling

   3.1 TCAD (Technology CAD)

Physics-based simulations solving coupled partial differential equations.

 Key Equations: 

-  Poisson Equation  (electrostatics):
  $$
  \nabla \cdot (\epsilon \nabla \psi) = -\rho = -q(p - n + N_D^+ - N_A^-)
  $$

-  Drift-Diffusion  (carrier transport):
  $$
  \mathbf{J}_n = qn\mu_n\mathbf{E} + qD_n\nabla n
  $$
  $$
  \mathbf{J}_p = qp\mu_p\mathbf{E} - qD_p\nabla p
  $$

-  Continuity Equations: 
  $$
  \frac{\partial n}{\partial t} = \frac{1}{q}\nabla \cdot \mathbf{J}_n + G - R
  $$
  $$
  \frac{\partial p}{\partial t} = -\frac{1}{q}\nabla \cdot \mathbf{J}_p + G - R
  $$

-  Reaction-Diffusion  (dopant diffusion):
  $$
  \frac{\partial C}{\partial t} = \nabla \cdot (D(C, T) \nabla C) + R(C, T)
  $$

-  Navier-Stokes  (gas flow in chambers):
  $$
  \rho \left(\frac{\partial \mathbf{u}}{\partial t} + \mathbf{u} \cdot \nabla \mathbf{u}\right) = -\nabla p + \mu \nabla^2 \mathbf{u} + \mathbf{f}
  $$

   3.2 Surrogate Modeling

Train fast approximations on TCAD outputs:

$$
\hat{f}(\mathbf{x}) \approx f_{\text{TCAD}}(\mathbf{x})
$$

 Methods: 
- Neural networks (feedforward, convolutional)
- Polynomial Chaos Expansion (PCE)
- Radial basis function networks
- Kriging / Gaussian processes

 Physics-Informed Neural Networks (PINNs): 

$$
\mathcal{L} = \mathcal{L}_{\text{data}} + \lambda \cdot \mathcal{L}_{\text{physics}}
$$

Where:
$$
\mathcal{L}_{\text{physics}} = \frac{1}{N_f}\sum_{i=1}^{N_f} \left|\mathcal{F}[\hat{u}](\mathbf{x}_i)\right|^2
$$

and $\mathcal{F}$ is the differential operator from the governing PDE.



  4. Multi-Objective Optimization

Real semiconductor optimization involves multiple competing objectives.

   4.1 Problem Formulation

 Vector-valued objective: 

$$
\min_{\mathbf{x} \in \mathcal{X}} \, \mathbf{F}(\mathbf{x}) = \begin{bmatrix} f_1(\mathbf{x}) \\ f_2(\mathbf{x}) \\ \vdots \\ f_k(\mathbf{x}) \end{bmatrix}
$$

 Typical objectives: 
- Maximize yield: $\max Y(\mathbf{x})$
- Minimize within-wafer variation: $\min \text{WIWNU}(\mathbf{x})$
- Maximize throughput: $\max T(\mathbf{x})$
- Meet electrical specs: $V_{th}, I_{dsat}, I_{off}, \ldots$

   4.2 Pareto Optimality

 Dominance relation:  $\mathbf{x}$ dominates $\mathbf{x}'$ if:
$$
f_i(\mathbf{x}) \leq f_i(\mathbf{x}') \; \forall i \quad \text{and} \quad f_j(\mathbf{x}) < f_j(\mathbf{x}') \; \text{for some } j
$$

 Pareto front:  Set of all non-dominated solutions.

   4.3 Solution Methods

 Evolutionary Methods: 
- NSGA-II, NSGA-III (non-dominated sorting)
- MOEA/D (decomposition-based)
- SPEA2 (strength Pareto)

 Multi-Objective Bayesian Optimization: 
- ParEGO (scalarization with random weights)
- EHVI (Expected Hypervolume Improvement)
- MESMO (Max-value Entropy Search for MOO)

 Scalarization Approaches: 

-  Weighted sum: 
  $$
  \min_{\mathbf{x}} \sum_{i=1}^{k} w_i f_i(\mathbf{x}), \quad \sum_i w_i = 1
  $$

-  Chebyshev (min-max): 
  $$
  \min_{\mathbf{x}} \max_{i} \left\{w_i \left|f_i(\mathbf{x}) - z_i^*\right|\right\}
  $$
  where $z_i^*$ is the utopia point.

-  $\epsilon$-constraint: 
  $$
  \min_{\mathbf{x}} f_1(\mathbf{x}) \quad \text{s.t.} \quad f_i(\mathbf{x}) \leq \epsilon_i, \; i = 2, \ldots, k
  $$



  5. Optimization Under Uncertainty

   5.1 Robust Optimization

Optimize for worst-case performance over uncertainty set $\mathcal{U}$:

$$
\min_{\mathbf{x} \in \mathcal{X}} \max_{\mathbf{u} \in \mathcal{U}} f(\mathbf{x}, \mathbf{u})
$$

 Common uncertainty sets: 

-  Box uncertainty: 
  $$
  \mathcal{U} = \{\mathbf{u} : \|u\|_\infty \leq \Gamma\}
  $$

-  Ellipsoidal uncertainty: 
  $$
  \mathcal{U} = \{\mathbf{u} : \mathbf{u}^T \boldsymbol{\Sigma}^{-1} \mathbf{u} \leq \Gamma^2\}
  $$

   5.2 Chance-Constrained Optimization

Require constraints to hold with high probability:

$$
\min_{\mathbf{x}} \mathbb{E}_\xi[f(\mathbf{x}, \xi)]
$$
$$
\text{s.t.} \quad \Pr\left[g_i(\mathbf{x}, \xi) \leq 0\right] \geq 1 - \alpha_i, \quad i = 1, \ldots, m
$$

This naturally models  yield requirements  (e.g., 95% of dies must meet spec).

 Solution approaches: 
- Sample Average Approximation (SAA)
- Scenario optimization
- Distributionally robust reformulation

   5.3 Uncertainty Propagation

 Polynomial Chaos Expansion (PCE): 

$$
y(\mathbf{x}, \boldsymbol{\xi}) = \sum_{|\boldsymbol{\alpha}| \leq p} c_{\boldsymbol{\alpha}}(\mathbf{x}) \, \Psi_{\boldsymbol{\alpha}}(\boldsymbol{\xi})
$$

Where:
- $\boldsymbol{\xi}$ = random input vector
- $\Psi_{\boldsymbol{\alpha}}$ = multivariate orthogonal polynomials
- $c_{\boldsymbol{\alpha}}$ = expansion coefficients

 Statistics from PCE: 

- Mean: $\mathbb{E}[y] = c_{\mathbf{0}}$
- Variance: $\text{Var}(y) = \sum_{|\boldsymbol{\alpha}| > 0} c_{\boldsymbol{\alpha}}^2 \langle \Psi_{\boldsymbol{\alpha}}^2 \rangle$
- Sobol indices directly from coefficients

 Monte Carlo Methods: 
- Latin Hypercube Sampling (LHS)
- Quasi-Monte Carlo (Sobol, Halton sequences)
- Importance Sampling



  6. Run-to-Run Control & Adaptive Optimization

Static optimization is insufficient—processes drift over time.

   6.1 EWMA Control

 Exponentially Weighted Moving Average: 

$$
\hat{y}_{t+1} = \lambda y_t + (1 - \lambda)\hat{y}_t
$$

 Recipe update: 

$$
u_{t+1} = u_t + G \cdot (\text{target} - \hat{y}_{t+1})
$$

Where:
- $\lambda \in (0, 1)$ = smoothing parameter
- $G$ = controller gain matrix

   6.2 Model Predictive Control (MPC)

 Optimization problem at each step: 

$$
\min_{\mathbf{u}_{t:t+H}} \sum_{k=0}^{H} \ell(y_{t+k}, u_{t+k})
$$

Subject to:
- Dynamic model: $y_{t+k+1} = f(y_{t+k}, u_{t+k})$
- State constraints: $y_{t+k} \in \mathcal{Y}$
- Input constraints: $u_{t+k} \in \mathcal{U}$

 Algorithm: 
1. Predict future states over horizon $H$
2. Optimize control trajectory
3. Apply first control action $u_t$
4. Measure new state, repeat

   6.3 Reinforcement Learning

 MDP Formulation: 
-  State  $s_t$: metrology measurements, tool state, lot history
-  Action  $a_t$: recipe adjustments
-  Reward  $r_t$: yield, quality, throughput
-  Transition : $s_{t+1} \sim P(s_{t+1} | s_t, a_t)$

 Objective: 

$$
\max_\pi \mathbb{E}\left[\sum_{t=0}^{\infty} \gamma^t r_t\right]
$$

 Methods: 
- Policy gradient (PPO, A3C)
- Q-learning (DQN, SAC)
- Model-based RL (MuZero, Dreamer)

 Challenges in semiconductor: 
- Sample efficiency (can't run millions of wafers)
- Safety constraints (must not damage equipment)
- Sim-to-real transfer gap
- Partial observability



  7. Modern Machine Learning Approaches

| Approach | Architecture | Application |
|----------|--------------|-------------|
|  CNNs on wafer maps  | Convolutional Neural Networks | Defect classification, yield prediction, pattern recognition |
|  Transformers  | Attention-based sequence models | Process flow modeling, recipe optimization |
|  Graph Neural Networks  | Message-passing on graphs | Layout-dependent effects, process flow structure |
|  Variational Autoencoders  | Encoder-decoder with latent space | Recipe generation, anomaly detection |
|  Diffusion Models  | Denoising score matching | Process space exploration, design generation |
|  Causal Inference  | Structural causal models | Root cause analysis, counterfactual reasoning |

   7.1 Deep Learning for Yield Prediction

 Wafer Map CNN: 

$$
\hat{y} = \text{softmax}\left(\mathbf{W}_L \cdot \text{ReLU}\left(\cdots\text{ReLU}(\mathbf{W}_1 * \mathbf{X} + \mathbf{b}_1)\cdots\right) + \mathbf{b}_L\right)
$$

Where $*$ denotes convolution, $\mathbf{X}$ is the wafer map.

   7.2 Causal Discovery

 Structural Causal Model: 

$$
X_i := f_i(\text{Pa}(X_i), U_i)
$$

Where $\text{Pa}(X_i)$ are parent variables in the causal graph.

 Do-calculus for interventions: 

$$
P(Y | \text{do}(X=x)) \neq P(Y | X=x)
$$



  8. Key Mathematical Challenges

| Challenge | Description | Mathematical Implication |
|-----------|-------------|-------------------------|
|  Non-convexity  | Many local optima, complex landscapes | Global optimization methods needed |
|  Mixed variables  | Continuous + discrete (tool selection, recipe ID) | Mixed-integer programming, hybrid methods |
|  Black-box  | True function unknown, only noisy observations | Derivative-free optimization |
|  Expensive evaluation  | Hours/days per experiment, USD 1K–USD 100K per wafer | Sample-efficient methods (BO) |
|  Non-stationarity  | Optimal settings drift over time | Adaptive/online learning |
|  Multi-scale  | nm features, mm uniformity, second-to-day timescales | Hierarchical modeling |
|  High constraints  | Equipment limits, safety, process windows | Constrained optimization |
|  Partial observability  | Limited metrology, hidden states | State estimation, filtering |



  9. Frontier Research Directions

-  Digital Twins : Complete virtual fab models for simulation-based optimization
  - Real-time synchronization with physical fab
  - What-if scenario analysis
  - Predictive maintenance

-  Federated Learning : Cross-fab learning without sharing proprietary data
  - Privacy-preserving optimization
  - Collaborative model training

-  Transfer Learning : Adapting models across technology nodes
  - 7nm → 5nm → 3nm knowledge transfer
  - Equipment-to-equipment transfer

-  Active Learning : Optimal experiment selection under budget constraints
  - Information-theoretic criteria
  - Multi-fidelity strategies

-  Meta-Learning : Learning optimization strategies that generalize
  - Learning to optimize
  - Few-shot adaptation to new processes

-  Foundation Models : Large pretrained models for semiconductor processes
  - Cross-process representation learning
  - Natural language interfaces

-  Quantum Computing : Potential for combinatorial optimization
  - QAOA for discrete scheduling
  - Quantum annealing for layout optimization



  10. Unified Mathematical Formulation

The complete semiconductor optimization problem can be written as:

$$
\begin{aligned}
\min_{\mathbf{x} \in \mathcal{X}} \quad & \mathbb{E}_{\boldsymbol{\xi}}\left[\mathbf{F}(\mathbf{x}, \boldsymbol{\xi})\right] \\[1em]
\text{s.t.} \quad & \Pr\left[g_i(\mathbf{x}, \boldsymbol{\xi}) \leq 0\right] \geq 1 - \alpha_i, \quad i = 1, \ldots, m \\[0.5em]
& h_j(\mathbf{x}) = 0, \quad j = 1, \ldots, p \\[0.5em]
& \mathbf{x} \in \mathcal{X} \subseteq \mathbb{R}^{d_c} \times \mathbb{Z}^{d_d}
\end{aligned}
$$

Where:
- $\mathbf{F}(\mathbf{x}, \boldsymbol{\xi})$ = vector-valued objective (yield, variation, throughput, ...)
- $\boldsymbol{\xi}$ = stochastic variation (uncontrollable parameters)
- $g_i$ = chance constraints (specs that must be met with high probability)
- $h_j$ = equality constraints (physical laws, conservation)
- $\mathcal{X}$ = mixed continuous-discrete feasible region
- $d_c$ = number of continuous variables
- $d_d$ = number of discrete/integer variables

 This represents one of the most challenging applied optimization problems in existence , combining:
- High dimensionality ($d \sim 100\text{–}1000$)
- Expensive black-box evaluations
- Multiple competing objectives
- Stochastic constraints
- Mixed-integer variables
- Non-stationary dynamics