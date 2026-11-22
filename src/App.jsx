import { useEffect, useState } from 'react'
import { Link, NavLink, Route, Routes } from 'react-router-dom'
import { Gauge, GitFork, Lock, Mail, Menu, Moon, Network, Radio, Server, Sun, Workflow } from 'lucide-react'
import { posts, projects, services } from './data'

const iconMap = { Gauge, Network, Server, Workflow }

const githubUser = import.meta.env.VITE_GITHUB_USERNAME || ''
const githubUrl = githubUser ? `https://github.com/${githubUser}` : 'https://github.com/'
const statusUrl = import.meta.env.VITE_STATUS_URL || ''

function Logo() {
  return <Link className="logo" to="/" aria-label="SawyerLab home"><span className="logo-mark">S<span /></span><span>Sawyer<span>Lab</span></span></Link>
}

function Layout({ children }) {
  const [theme, setTheme] = useState(() => localStorage.getItem('theme') || 'dark')
  const [open, setOpen] = useState(false)
  useEffect(() => { document.documentElement.dataset.theme = theme; localStorage.setItem('theme', theme) }, [theme])
  const links = ['About', 'Services', 'Projects', 'Blog', 'Contact']
  return <>
    <header><div className="shell nav"><Logo /><button className="menu" onClick={() => setOpen(!open)} aria-label="Toggle menu"><Menu /></button>
      <nav className={open ? 'open' : ''} onClick={() => setOpen(false)}>
        {links.map(x => <NavLink key={x} to={`/${x.toLowerCase()}`}>{x}</NavLink>)}
        <a href="/private/" className="private-link"><Lock size={14} /> Private</a>
      </nav>
      <button className="theme" onClick={() => setTheme(theme === 'dark' ? 'light' : 'dark')} aria-label="Change colour theme">{theme === 'dark' ? <Sun /> : <Moon />}</button>
    </div></header>
    <main>{children}</main>
    <footer><div className="shell footer-grid"><div><Logo /><p>A personal homelab for self-hosting, networking, automation and technology.</p></div><div><span className="eyebrow">Navigate</span>{links.slice(0,4).map(x => <Link key={x} to={`/${x.toLowerCase()}`}>{x}</Link>)}</div><div><span className="eyebrow">Connect</span><a href={githubUrl} target="_blank" rel="noreferrer">GitHub</a><Link to="/contact">Contact</Link><a href="/private/">Private portal</a></div></div><div className="shell copyright"><span>© {new Date().getFullYear()} SawyerLab</span><span>Built in the lab · hosted at sawyerlab.co.uk</span></div></footer>
  </>
}

const PageHead = ({ kicker, title, text }) => <section className="page-head shell reveal"><span className="eyebrow">{kicker}</span><h1>{title}</h1><p>{text}</p></section>

function StatusPanel() {
  return <div className="status-panel glass"><div><span className="pulse" /><span>Lab status</span></div><strong>{statusUrl ? 'View live status' : 'Demo status'}</strong><p>{statusUrl ? 'Live availability is published on the status page.' : 'Status integration is not configured yet.'}</p>{statusUrl && <a href={statusUrl} target="_blank" rel="noreferrer">Open status page</a>}</div>
}

function Home() {
  return <>
    <section className="hero"><div className="grid-bg" /><div className="orb" /><div className="shell hero-grid"><div className="hero-copy reveal"><span className="eyebrow"><i /> Systems online · experiments active</span><h1>Build.<br />Host. <em>Automate.</em></h1><p>SawyerLab is a personal technology lab exploring self-hosting, networking, automation and the craft of running useful systems.</p><div className="actions"><Link className="button primary" to="/projects">Explore projects</Link><Link className="button secondary" to="/about">Enter the lab</Link></div><div className="hero-meta"><span><b>01</b> infrastructure</span><span><b>02</b> experiments</span><span><b>03</b> field notes</span></div></div><div className="terminal glass reveal"><div className="terminal-top"><span /><span /><span /><b>sawyer@lab:~</b></div><pre><code><i>$</i> labctl overview{`\n\n`}HOST       <strong>sawyerlab</strong>{`\n`}MODE       <strong>learning_in_public</strong>{`\n`}FOCUS      <strong>self-host · network · automate</strong>{`\n`}UPTIME     <strong>{statusUrl ? 'see live status ↗' : 'not configured'}</strong>{`\n\n`}<i>$</i> <span className="cursor">_</span></code></pre><StatusPanel /></div></div></section>
    <section className="section shell"><div className="section-title"><div><span className="eyebrow">What happens here</span><h2>Practical technology,<br /><em>under the surface.</em></h2></div><p>The lab is where ideas become running systems—built to understand the whole stack, not just the polished interface.</p></div><div className="service-grid">{services.map((s, i) => { const I = iconMap[s.icon]; return <article className="card" key={s.title}><span className="card-num">0{i+1}</span><I /><h3>{s.title}</h3><p>{s.text}</p></article> })}</div></section>
    <section className="section band"><div className="shell split"><div><span className="eyebrow">Current work</span><h2>Experiments with<br />real-world <em>edges.</em></h2><p>Each project starts with a question: can this be simpler, more reliable, or more understandable?</p><Link className="text-link" to="/projects">See all projects</Link></div><ProjectList limit={2} /></div></section>
  </>
}

function About() { return <><PageHead kicker="About / 01" title="A lab for learning by running things." text="SawyerLab is a personal homelab: part workshop, part test bench, and part living documentation." /><section className="section shell prose-grid"><div><h2>Why it exists</h2><p>Modern technology is easiest to understand when you can take it apart, rebuild it and keep it alive. SawyerLab creates room for that process—from the network cable to the interface.</p><p>The goal is not scale for its own sake. It is to build useful, maintainable systems; learn from the failures; and share the patterns that hold up.</p></div><aside className="manifesto glass"><span className="eyebrow">Lab principles</span>{['Own the fundamentals', 'Automate repeatable work', 'Document the sharp edges', 'Design for recovery', 'Keep curiosity in the loop'].map((x,i)=><div key={x}><b>0{i+1}</b>{x}</div>)}</aside></section></> }

function Services() { return <><PageHead kicker="Capabilities / 02" title="The systems behind the experiments." text="Four connected disciplines form the working surface of SawyerLab." /><section className="section shell detail-grid">{services.map(s => { const I=iconMap[s.icon]; return <article className="detail-card" key={s.title}><I/><div><h2>{s.title}</h2><p>{s.text}</p><div className="tags">{s.tags.map(t=><span key={t}>{t}</span>)}</div></div></article>})}</section></> }

function ProjectList({ limit }) { return <div className="project-list">{projects.slice(0, limit).map((p,i)=><article className="project" key={p.name}><div className="project-top"><span className={`status ${p.status}`}>{p.status}</span><span>0{i+1}</span></div><h3>{p.name}</h3><p>{p.description}</p><div className="tags">{p.stack.map(t=><span key={t}>{t}</span>)}</div>{p.repo ? <a href={p.repo}>View repository</a> : <span className="unconfigured">Repository link not configured</span>}</article>)}</div> }
function Projects() { return <><PageHead kicker="Projects / 03" title="Work in progress, by design." text="Selected infrastructure, networking and automation experiments from the lab." /><section className="section shell"><ProjectList /></section></> }

function Blog() { return <><PageHead kicker="Field notes / 04" title="Notes from the build log." text="Lessons, decisions and useful failures from running a small but ambitious homelab." /><section className="section shell post-list">{posts.map(p=><article key={p.title}><div><span>{p.date}</span><b>{p.category}</b></div><div><h2>{p.title}</h2><p>{p.excerpt}</p><span className="unconfigured">Draft placeholder</span></div></article>)}</section></> }

function Contact() { return <><PageHead kicker="Contact / 05" title="Trade notes. Compare builds." text="SawyerLab is always open to thoughtful conversations about infrastructure, automation and making technology more understandable." /><section className="section shell contact-grid"><div><h2>Start a conversation</h2><p>Replace the placeholder address below before launch, or configure your preferred form service.</p><a className="contact-line" href="mailto:hello@sawyerlab.co.uk"><Mail/>hello@sawyerlab.co.uk <span>placeholder</span></a><a className="contact-line" href={githubUrl} target="_blank" rel="noreferrer"><GitFork/>{githubUser ? `github.com/${githubUser}` : 'GitHub account'}<span>{githubUser ? 'connected' : 'unconfigured'}</span></a></div><div className="contact-card glass"><Radio/><span className="eyebrow">Availability</span><h3>Usually building something.</h3><p>For project questions, collaboration or a friendly homelab comparison, email is the best route.</p></div></section></> }

function NotFound() { return <section className="page-head shell"><span className="eyebrow">Error / 404</span><h1>Signal lost.</h1><p>That route does not exist in this part of the lab.</p><Link className="button primary" to="/">Return home</Link></section> }

export default function App() { return <Layout><Routes><Route path="/" element={<Home/>}/><Route path="/about" element={<About/>}/><Route path="/services" element={<Services/>}/><Route path="/projects" element={<Projects/>}/><Route path="/blog" element={<Blog/>}/><Route path="/contact" element={<Contact/>}/><Route path="*" element={<NotFound/>}/></Routes></Layout> }
