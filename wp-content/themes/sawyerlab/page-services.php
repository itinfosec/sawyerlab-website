<?php get_header(); ?>
<header class="page-head shell"><span class="eyebrow">Capabilities</span><h1>The systems behind the experiments.</h1><p>Four connected disciplines form the working surface of SawyerLab.</p></header>
<section class="section shell detail-grid">
<?php $services = [
  ['Self-hosting','Running useful services on owned infrastructure, with an emphasis on portability, backups and learning by doing.',['Docker','Linux','Reverse proxy']],
  ['Networking','Exploring segmentation, secure remote access, DNS and the invisible systems that keep a homelab reachable.',['VLANs','DNS','VPN']],
  ['Automation','Turning repetitive maintenance into dependable workflows, from deployments to monitoring and housekeeping.',['APIs','CI/CD','Scripting']],
  ['Observability','Building a clear view of service health, resource use and availability before small issues become outages.',['Metrics','Logs','Alerts']],
]; foreach ($services as $service) : ?>
  <article class="detail-card"><span class="eyebrow">Capability</span><h2><?php echo esc_html($service[0]); ?></h2><p><?php echo esc_html($service[1]); ?></p><div class="tags"><?php foreach ($service[2] as $tag) : ?><span><?php echo esc_html($tag); ?></span><?php endforeach; ?></div></article>
<?php endforeach; ?>
</section>
<?php get_footer(); ?>
