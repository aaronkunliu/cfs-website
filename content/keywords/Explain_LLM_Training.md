Large Language Model (LLM) Training

LLM training is a multi-stage process that transforms a neural network with billions of random parameters into a system capable of understanding and generating human language. This guide covers the architecture, training objectives, and alignment techniques used to build modern LLMs.

---

## Core Architecture: The Transformer

### Self-Attention Mechanism

The fundamental innovation enabling LLMs is the self-attention mechanism:

$$\text{Attention}(Q, K, V) = \text{softmax}\left(\frac{QK^T}{\sqrt{d_k}}\right)V$$

Where:
- $Q$ = Query matrix (what am I looking for?)
- $K$ = Key matrix (what do I contain?)
- $V$ = Value matrix (what information do I provide?)
- $d_k$ = Key dimension (scaling factor for stability)

Transformer Block Components:
- Multi-head self-attention layers
- Feed-forward neural networks
- Layer normalization and residual connections
- Positional encodings/embeddings

---

### Multi-Head Attention

Allows the model to attend to different aspects simultaneously:

$$\text{MultiHead}(Q, K, V) = \text{Concat}(\text{head}_1, ..., \text{head}_h)W^O$$

Where each head:

$$\text{head}_i = \text{Attention}(QW_i^Q, KW_i^K, VW_i^V)$$

---

## Tokenization: Text to Numbers

### Common Approaches

Byte-Pair Encoding (BPE):
- Start with individual characters
- Iteratively merge most frequent adjacent pairs
- Creates vocabulary of subword units

SentencePiece:
- Works directly on raw text without pre-tokenization
- Language-agnostic approach

Key Parameters:
- Vocabulary size: 32,000–100,000+ tokens
- Tokens per word: ~1.3 for English, higher for other languages
- Coverage: Common words as single tokens, rare words split

---

## Pre-Training: Learning at Scale

### Training Objective

Next-Token Prediction:
Given a sequence of tokens, predict the next token.

Cross-Entropy Loss:

$$\mathcal{L} = -\sum_{t} \log P(x_t | x_1, x_2, ..., x_{t-1})$$

Perplexity (evaluation metric):

$$\text{PPL} = \exp\left(-\frac{1}{N} \sum_{i} \log P(x_i)\right)$$

Lower perplexity = better prediction.

---

### Training Data

Sources (trillions of tokens):
- Web crawls (Common Crawl)
- Books and academic papers
- Code repositories (GitHub)
- Wikipedia, news, forums
- Curated high-quality datasets

Data Pipeline:
- Filtering: Remove low-quality, toxic, or duplicate content
- Deduplication: Prevent memorization of repeated passages
- Mixing ratios: Balance code, math, prose, multilingual text

---

### Scaling Laws

Chinchilla Optimal Training:

$$\text{Tokens}_{\text{optimal}} \approx 20 \times \text{Parameters}$$

Compute Estimation:

$$\text{FLOPs} \approx 6 \times N \times D$$

Where:
- $N$ = Number of parameters
- $D$ = Number of training tokens

---

### Distributed Training

Parallelism Strategies:

• Data Parallelism: Same model replicated, different data batches → Scale batch size
• Tensor Parallelism: Individual layers split across GPUs → Large layers
• Pipeline Parallelism: Different layers on different GPUs → Deep models
• ZeRO Optimization: Shard optimizer states, gradients, parameters → Memory efficiency

---

### Training Dynamics

Optimizer: AdamW with weight decay

Learning Rate Schedule:
- Warmup period (gradual increase)
- Cosine decay (gradual decrease)

Stability Techniques:
- Mixed precision: FP16/BF16 with FP32 master weights
- Gradient clipping: Prevents exploding gradients
- Gradient checkpointing: Trades compute for memory
- Large batch sizes: Millions of tokens via gradient accumulation

---

## Post-Training: Alignment

### Supervised Fine-Tuning (SFT)

Train on curated instruction-response pairs:

Dataset:
- Human-written demonstrations of ideal behavior
- Thousands to millions of examples
- Much smaller than pre-training data

Purpose:
- Teaches assistant format
- How to follow instructions
- Appropriate response structure

---

### Reinforcement Learning from Human Feedback (RLHF)

Step 1: Train Reward Model
- Collect human rankings of response pairs
- Train model to predict preferences
- Output: Scalar reward for prompt-response pair

Step 2: Policy Optimization (PPO)

$$\text{Objective} = \mathbb{E}[R(\text{response})] - \beta \cdot \text{KL}[\pi_{\text{new}} \| \pi_{\text{sft}}]$$

Where:
- $R$ = reward model score
- $\beta$ = KL penalty coefficient
- $\pi_{\text{sft}}$ = SFT baseline policy

---

### Alternative Alignment Methods

Direct Preference Optimization (DPO):
- Skips reward model entirely
- Directly optimizes on preference pairs
- Simpler and increasingly popular

Constitutional AI:
- Model critiques and revises own outputs
- Based on explicit principles

RLAIF:
- Uses AI-generated feedback
- Alongside or instead of human feedback

---

## Model Scale and Cost

### Typical Frontier Model Specifications

• Parameters: 7B to 1T+ = Range of model sizes
• Training tokens: 1–15 trillion = Data scale
• Vocabulary size: 32K–100K tokens = Tokenizer capacity
• Context length: 4K–128K+ tokens = Input capacity
• Training cost: $10M–$100M+ = Compute investment
• Training time: Weeks to months = Duration
• GPU count: Thousands of GPUs = Hardware scale

---

## Evaluation

### Metrics

Perplexity:

$$\text{PPL} = \exp\left(-\frac{1}{N} \sum_{i} \log P(x_i)\right)$$

Common Benchmarks:
- MMLU — Knowledge across 57 subjects
- HellaSwag — Common sense reasoning
- GSM8K — Grade school math
- HumanEval — Code generation
- ARC — Science reasoning

Human Evaluation:
- Essential for subjective qualities
- Helpfulness, tone, accuracy

Red-Teaming:
- Adversarial testing for safety issues
- Finding failure modes

---

## Key Challenges

### Training Stability
- Loss spikes and divergence at scale
- Requires careful hyperparameter tuning
- Teams monitor and may roll back

### Memorization
- Models can memorize training data verbatim
- Privacy and copyright concerns
- Deduplication and filtering mitigate

### Catastrophic Forgetting
- Fine-tuning can degrade pre-training capabilities
- Mix pre-training data during fine-tuning
- Use careful learning rates

### Alignment Tax
- RLHF can reduce raw capability
- Balance helpfulness with safety
- Ongoing research challenge

---

## The Training Pipeline

### Complete Workflow

1. Data Collection & Curation → Gather terabytes of diverse text, filter, deduplicate

2. Tokenizer Training → Learn vocabulary (BPE/SentencePiece) from data

3. Pre-Training → Weeks/months on thousands of GPUs, next-token prediction

4. Supervised Fine-Tuning (SFT) → Train on curated instruction-response demonstrations

5. RLHF / Preference Optimization → Align to human preferences via reward modeling + RL (or DPO)

6. Evaluation & Iteration → Benchmark, red-team, identify issues, repeat

7. Deployment → Serving infrastructure, monitoring, ongoing feedback

---

## Recent Developments

### Mixture of Experts (MoE)
- Sparse models with specialized sub-networks
- Route inputs to relevant experts
- More parameters without proportional compute

### Extended Context
- From 2K tokens to 128K+ tokens
- Process entire books or codebases
- Techniques: RoPE, ALiBi, FlashAttention

### Multimodal Training
- Incorporate images, audio, video alongside text
- Vision encoders, audio encoders
- Unified representation learning

### Synthetic Data
- Use models to generate training data
- Especially for reasoning and code
- Bootstrap capabilities

### Reasoning Enhancements
- Chain-of-thought prompting
- Train models to "think step by step"
- Improved math and logic performance

### Tool Use and Agents
- Training to use calculators, search, code interpreters
- Multi-step autonomous goal pursuit
- Agentic capabilities

---

## Emergent Capabilities

At scale, LLMs exhibit emergent abilities:

- In-context learning: Few-shot examples in prompt
- Chain-of-thought reasoning: Step-by-step problem solving
- Instruction following: Generalize to new instructions
- Code generation: Write and debug programs
- Translation: Between languages without explicit training

These abilities appear suddenly as models scale—hard to predict in advance.

---

## Practical Impact

LLM training has enabled:

- AI Assistants: ChatGPT, Claude, Gemini
- Code Generation: GitHub Copilot, Cursor
- Translation & Summarization: Real-time multilingual processing
- Reasoning & Problem-Solving: Math, logic, analysis
- Creative Writing: Stories, poetry, content generation

---

## Key Takeaways

- Transformer architecture with self-attention enables modeling long-range dependencies
- Next-token prediction at massive scale produces emergent capabilities
- Scaling laws predict performance improvements with more compute and data
- Post-training alignment (SFT + RLHF/DPO) shapes models to be helpful and safe
- Distributed training across thousands of GPUs is essential for frontier models
- Evaluation combines benchmarks, human judgment, and adversarial testing

---

## Further Reading

- Attention Is All You Need (Vaswani et al., 2017)
- Scaling Laws for Neural Language Models (Kaplan et al., 2020)
- Training Compute-Optimal LLMs: Chinchilla (Hoffmann et al., 2022)
- RLHF and InstructGPT (Ouyang et al., 2022)
- Direct Preference Optimization (Rafailov et al., 2023)
- Mixture of Experts architectures

---

LLM training compresses human knowledge into neural network weights—the simple objective of predicting the next token, scaled massively, produces systems that understand and generate human language with remarkable capability.
