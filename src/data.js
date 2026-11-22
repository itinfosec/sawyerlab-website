export const services = [
  { icon: 'Server', title: 'Self-hosting', text: 'Running useful services on owned infrastructure, with an emphasis on portability, backups and learning by doing.', tags: ['Docker', 'Linux', 'Reverse proxy'] },
  { icon: 'Network', title: 'Networking', text: 'Exploring segmentation, secure remote access, DNS and the invisible systems that keep a homelab reachable.', tags: ['VLANs', 'DNS', 'VPN'] },
  { icon: 'Workflow', title: 'Automation', text: 'Turning repetitive maintenance into dependable workflows, from deployments to monitoring and housekeeping.', tags: ['APIs', 'CI/CD', 'Scripting'] },
  { icon: 'Gauge', title: 'Observability', text: 'Building a clear view of service health, resource use and availability before small issues become outages.', tags: ['Metrics', 'Logs', 'Alerts'] },
]

export const projects = [
  { status: 'online', name: 'Home service platform', description: 'A container-first foundation for deploying and updating internal tools behind a reverse proxy.', stack: ['Docker', 'Nginx', 'Linux'], repo: '' },
  { status: 'building', name: 'Network observability', description: 'A practical monitoring stack for visualising availability, traffic and infrastructure health.', stack: ['Grafana', 'Prometheus', 'Uptime Kuma'], repo: '' },
  { status: 'lab', name: 'Automation workshop', description: 'Small, reusable experiments that remove friction from backups, certificates and routine operations.', stack: ['Python', 'Ansible', 'GitHub Actions'], repo: '' },
]

export const posts = [
  { date: 'Coming soon', category: 'Self-hosting', title: 'Designing a homelab that is easy to recover', excerpt: 'Notes on treating backups, configuration and documentation as part of the build—not an afterthought.' },
  { date: 'Coming soon', category: 'Networking', title: 'A calmer approach to network segmentation', excerpt: 'A practical way to separate trusted devices, services and experiments without creating an unmanageable maze.' },
  { date: 'Coming soon', category: 'Automation', title: 'Automate the boring recovery steps first', excerpt: 'Why the best early automations are often the ones you hope you rarely need.' },
]
