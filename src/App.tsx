import { useEffect, useState } from 'react'
import type { LucideIcon } from 'lucide-react'
import {
  ArrowDown,
  ArrowUpRight,
  BarChart3,
  BrainCircuit,
  Check,
  ChevronRight,
  Code2,
  Database,
  ExternalLink,
  Github,
  GraduationCap,
  Heart,
  Linkedin,
  Mail,
  Menu,
  Network,
  Sparkles,
  X,
} from 'lucide-react'

type Skill = {
  name: string
  icon: LucideIcon
  tone: 'pink' | 'purple' | 'blue' | 'green'
}

type Project = {
  number: string
  title: string
  description: string
  tag: string
  status?: string
  icon: LucideIcon
}

const skills: Skill[] = [
  { name: 'Python', icon: Code2, tone: 'pink' },
  { name: 'C++', icon: Code2, tone: 'purple' },
  { name: 'SQL', icon: Database, tone: 'blue' },
  { name: 'MySQL', icon: Database, tone: 'blue' },
  { name: 'Pandas', icon: BarChart3, tone: 'green' },
  { name: 'NumPy', icon: Network, tone: 'purple' },
  { name: 'Matplotlib', icon: BarChart3, tone: 'pink' },
  { name: 'Machine Learning', icon: BrainCircuit, tone: 'purple' },
  { name: 'Power BI', icon: BarChart3, tone: 'blue' },
  { name: 'Git & GitHub', icon: Github, tone: 'pink' },
]

const projects: Project[] = [
  {
    number: '01',
    title: 'Smart Door Automation',
    description: 'An IoT sensor-based automatic door designed for seamless, responsive access.',
    tag: 'Team Leader',
    icon: Network,
  },
  {
    number: '02',
    title: 'AI Mentor',
    description: 'An AI-based academic learning assistant created to support more focused learning.',
    tag: 'In progress',
    status: 'Under Development',
    icon: BrainCircuit,
  },
  {
    number: '03',
    title: 'Automatic Street Light',
    description: 'Sensor-based lighting automation that responds intelligently to its surroundings.',
    tag: 'Automation',
    icon: Sparkles,
  },
]

const certificates = [
  'Python for Beginners',
  'Basics of Python',
  'Mathematics for Data Science',
  'IoT Project Competition',
  'Great PBL Hunt',
]

const education = [
  { year: '2023 — Present', title: 'B.Tech Artificial Intelligence & Data Science', school: 'Matoshri College of Engineering and Research Centre, Nashik', result: 'CGPA 9.50' },
  { year: '2023', title: 'Higher Secondary Certificate', school: 'KJS College, Kopargaon', result: '84 marks' },
  { year: '2021', title: 'Secondary School Certificate', school: 'Kanya Mahavidyalaya, Kolpewadi', result: '92%' },
]

const navItems = [
  { label: 'About', id: 'about' },
  { label: 'Skills', id: 'skills' },
  { label: 'Projects', id: 'projects' },
  { label: 'Contact', id: 'contact' },
]

function App() {
  const [menuOpen, setMenuOpen] = useState(false)
  const [scrollProgress, setScrollProgress] = useState(0)

  useEffect(() => {
    const handleScroll = () => {
      const scrollable = document.documentElement.scrollHeight - window.innerHeight
      setScrollProgress(scrollable > 0 ? (window.scrollY / scrollable) * 100 : 0)
    }

    handleScroll()
    window.addEventListener('scroll', handleScroll, { passive: true })
    return () => window.removeEventListener('scroll', handleScroll)
  }, [])

  useEffect(() => {
    const revealElements = document.querySelectorAll<HTMLElement>('.reveal')
    const observer = new IntersectionObserver(
      (entries) => entries.forEach((entry) => {
        if (entry.isIntersecting) entry.target.classList.add('is-visible')
      }),
      { threshold: 0.1 },
    )
    revealElements.forEach((element) => observer.observe(element))
    return () => observer.disconnect()
  }, [])

  const scrollToSection = (id: string) => {
    document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' })
    setMenuOpen(false)
  }

  return (
    <div className="site-shell">
      <div className="scroll-progress" style={{ width: `${scrollProgress}%` }} />
      <header className="site-header">
        <div className="container header-inner">
          <button className="brand" onClick={() => scrollToSection('home')} aria-label="Go to top">
            <span className="brand-mark">GC</span>
            <span className="brand-name">Geeta Chine</span>
          </button>
          <nav className={`desktop-nav ${menuOpen ? 'mobile-nav-open' : ''}`} aria-label="Main navigation">
            {navItems.map((item) => (
              <button key={item.id} onClick={() => scrollToSection(item.id)}>{item.label}</button>
            ))}
            <a className="nav-cta" href="#contact" onClick={() => setMenuOpen(false)}>Let's connect <ArrowUpRight size={15} /></a>
          </nav>
          <button className="menu-toggle" onClick={() => setMenuOpen(!menuOpen)} aria-label={menuOpen ? 'Close menu' : 'Open menu'} aria-expanded={menuOpen}>
            {menuOpen ? <X size={22} /> : <Menu size={22} />}
          </button>
        </div>
      </header>

      <main>
        <section className="hero-section" id="home">
          <div className="hero-orb hero-orb-one" />
          <div className="hero-orb hero-orb-two" />
          <div className="container hero-grid">
            <div className="hero-copy reveal is-visible">
              <div className="eyebrow"><span className="eyebrow-dot" /> Available for internship opportunities</div>
              <h1>Turning data into <span className="gradient-text">insights</span> and ideas into <span className="gradient-text">innovation.</span></h1>
              <p className="hero-intro">Hi, I’m Geeta — a curious AI & Data Science student who enjoys finding meaning in data and building solutions that make a difference.</p>
              <div className="hero-actions">
                <button className="primary-button" onClick={() => scrollToSection('projects')}>Explore my work <ArrowUpRight size={18} /></button>
                <a className="text-button" href="#contact">Get in touch <ChevronRight size={17} /></a>
              </div>
              <div className="hero-meta">
                <span><span className="status-dot" /> B.Tech AI & DS</span>
                <span className="meta-divider" />
                <span>Based in Nashik, India</span>
              </div>
            </div>
            <div className="hero-visual reveal is-visible" style={{ '--reveal-delay': '160ms' } as React.CSSProperties}>
              <div className="portrait-glow" />
              <div className="portrait-card">
                <img className="portrait-image" src="/geeta_cha_phooto.jpeg" alt="Geeta Chine" />
                <div className="portrait-lines" />
                <div className="portrait-caption"><span>AI & DS</span><span>2026</span></div>
              </div>
              <div className="floating-card floating-card-top"><BarChart3 size={18} /><span>Data curious</span></div>
              <div className="floating-card floating-card-bottom"><span className="mini-check"><Check size={13} /></span><span>Always learning</span></div>
              <div className="visual-label">01 / profile</div>
            </div>
          </div>
          <button className="scroll-cue" onClick={() => scrollToSection('about')} aria-label="Scroll to about section"><span>Scroll to explore</span><ArrowDown size={16} /></button>
        </section>

        <section className="section about-section" id="about">
          <div className="container about-grid">
            <div className="section-heading reveal"><span className="section-kicker">01 — About me</span><h2>Curiosity is the <em>starting point</em> of everything I do.</h2></div>
            <div className="about-content reveal" style={{ '--reveal-delay': '120ms' } as React.CSSProperties}>
              <p className="lead-copy">I’m a third-year B.Tech student specializing in Artificial Intelligence & Data Science at Matoshri College of Engineering and Research Centre, Nashik.</p>
              <p>I’m interested in the space where analytical thinking meets creativity — using programming, data and emerging AI tools to understand problems deeply and build practical solutions.</p>
              <div className="about-facts">
                <div><strong>9.50</strong><span>Current CGPA</span></div>
                <div><strong>03+</strong><span>Project ideas</span></div>
                <div><strong>∞</strong><span>Questions to ask</span></div>
              </div>
            </div>
          </div>
        </section>

        <section className="section skills-section" id="skills">
          <div className="container">
            <div className="section-heading centered reveal"><span className="section-kicker">02 — Toolkit</span><h2>Skills I’m building, <em>one layer at a time.</em></h2><p>From writing my first line of code to making sense of complex datasets, I’m constantly expanding my toolkit.</p></div>
            <div className="skills-grid">
              {skills.map((skill, index) => {
                const Icon = skill.icon
                return <div className={`skill-card ${skill.tone} reveal`} style={{ '--reveal-delay': `${index * 45}ms` } as React.CSSProperties} key={skill.name}><span className="skill-icon"><Icon size={20} /></span><span>{skill.name}{skill.name === 'Power BI' && <small>Learning</small>}</span></div>
              })}
            </div>
          </div>
        </section>

        <section className="section projects-section" id="projects">
          <div className="container">
            <div className="section-heading projects-heading reveal"><div><span className="section-kicker">03 — Selected work</span><h2>Ideas turned into <em>action.</em></h2></div><span className="heading-note">A selection of things I’ve<br />been exploring and building.</span></div>
            <div className="projects-list">
              {projects.map((project, index) => {
                const Icon = project.icon
                return <article className="project-card reveal" style={{ '--reveal-delay': `${index * 100}ms` } as React.CSSProperties} key={project.title}><div className="project-number">{project.number}</div><div className="project-icon"><Icon size={28} /></div><div className="project-info"><span className="project-tag">{project.tag}</span><h3>{project.title}</h3><p>{project.description}</p>{project.status && <span className="project-status">{project.status}</span>}</div><div className="project-arrow"><ArrowUpRight size={22} /></div></article>
              })}
            </div>
          </div>
        </section>

        <section className="section education-section" id="education">
          <div className="container education-grid">
            <div className="section-heading reveal"><span className="section-kicker">04 — Education</span><h2>The foundation<br />for <em>what’s next.</em></h2><div className="education-icon"><GraduationCap size={32} /></div></div>
            <div className="timeline reveal" style={{ '--reveal-delay': '120ms' } as React.CSSProperties}>
              {education.map((item) => <div className="timeline-item" key={item.title}><span className="timeline-year">{item.year}</span><div className="timeline-line"><span /></div><div className="timeline-content"><h3>{item.title}</h3><p>{item.school}</p><strong>{item.result}</strong></div></div>)}
            </div>
          </div>
        </section>

        <section className="section certificates-section">
          <div className="container certificates-grid">
            <div className="section-heading reveal"><span className="section-kicker">05 — Milestones</span><h2>Learning never<br /><em>goes out of style.</em></h2></div>
            <div className="certificate-list reveal" style={{ '--reveal-delay': '120ms' } as React.CSSProperties}>
              {certificates.map((certificate, index) => <div className="certificate-row" key={certificate}><span className="certificate-index">0{index + 1}</span><span>{certificate}</span><span className="certificate-provider">{index < 3 ? 'Simplilearn' : 'Project'}</span><Check size={16} /></div>)}
            </div>
          </div>
        </section>

        <section className="section interests-section">
          <div className="container interests-inner reveal"><div><span className="section-kicker">06 — Beyond the screen</span><h2>Powered by <em>curiosity</em>,<br />grounded in <em>creativity.</em></h2></div><div className="interest-cloud"><span>Problem Solving</span><span>Creativity</span><span>Logical Thinking</span><span>Dancing</span><span>Exploring Technology</span></div></div>
        </section>

        <section className="contact-section" id="contact">
          <div className="contact-orb" />
          <div className="container contact-inner reveal"><span className="section-kicker">07 — Let’s connect</span><h2>Have an idea?<br /><em>Let’s talk about it.</em></h2><p>I’m always open to learning, collaborating and connecting with people who are building something meaningful.</p><div className="contact-actions"><a className="primary-button" href="mailto:gitachine127@gmail.com">Say hello <Mail size={18} /></a><a className="resume-button" href="#contact" onClick={(event) => event.preventDefault()}>Download resume <ArrowDown size={17} /></a></div><div className="social-links"><a href="mailto:gitachine127@gmail.com"><Mail size={18} /> gitachine127@gmail.com</a><a href="https://github.com/gitachine5115" target="_blank" rel="noreferrer"><Github size={18} /> GitHub <ExternalLink size={13} /></a><a href="https://www.linkedin.com/in/geeta-chine-857817375/" target="_blank" rel="noreferrer"><Linkedin size={18} /> LinkedIn <ExternalLink size={13} /></a></div></div>
        </section>
      </main>

      <footer className="site-footer"><div className="container footer-inner"><span>© 2026 Geeta Chine</span><span>Built with curiosity <Heart size={13} fill="currentColor" /></span><button onClick={() => scrollToSection('home')}>Back to top <ArrowUpRight size={14} /></button></div></footer>
    </div>
  )
}

export default App
