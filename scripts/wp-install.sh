#!/bin/sh
set -eu

cd /var/www/html
echo "Waiting for site files and database..."
attempt=0
until wp core version >/dev/null 2>&1; do
  attempt=$((attempt + 1))
  [ "$attempt" -lt 60 ] || { echo "Site files were not ready in time."; exit 1; }
  sleep 2
done

if ! wp core is-installed >/dev/null 2>&1; then
  wp core install --url="$WP_URL" --title="$WP_TITLE" --admin_user="$WP_ADMIN_USER" --admin_password="$WP_ADMIN_PASSWORD" --admin_email="$WP_ADMIN_EMAIL" --skip-email
fi

wp theme activate sawyerlab
wp rewrite structure '/%postname%/' --hard

create_page() {
  title="$1"; slug="$2"; content="$3"
  existing="$(wp post list --post_type=page --name="$slug" --field=ID --format=ids)"
  if [ -z "$existing" ]; then
    wp post create --post_type=page --post_status=publish --post_title="$title" --post_name="$slug" --post_content="$content" --porcelain
  else
    printf '%s' "$existing"
  fi
}

home_id="$(create_page 'Home' 'home' '')"
create_page 'About' 'about' '<p>SawyerLab is a personal homelab: part workshop, part test bench, and part living documentation.</p>' >/dev/null
create_page 'Services' 'services' '' >/dev/null
blog_id="$(create_page 'Blog' 'blog' '')"
contact_id="$(create_page 'Contact' 'contact' '<p>Use the site editor to add your preferred contact details or form block here.</p>')"
create_page 'Private' 'private' '<p>Add private documentation, links, or operational notes here. This content is only rendered for authenticated users.</p>' >/dev/null

# Migrate the original starter copy without overwriting user-edited contact content.
contact_content="$(wp post get "$contact_id" --field=post_content)"
if [ "$contact_content" = '<p>Use the WordPress editor to add your preferred contact details or form block here.</p>' ]; then
  wp post update "$contact_id" --post_content='<p>Use the site editor to add your preferred contact details or form block here.</p>' >/dev/null
fi

wp option update show_on_front page
wp option update page_on_front "$home_id"
wp option update page_for_posts "$blog_id"
wp option update blogdescription 'Self-hosting, networking, automation and technology'
wp option update timezone_string 'Europe/London'
wp option update default_comment_status closed
wp option update default_ping_status closed

if [ -z "$(wp post list --post_type=project --field=ID --format=ids)" ]; then
  wp post create --post_type=project --post_status=publish --post_title='Home service platform' --post_excerpt='A container-first foundation for deploying and updating internal tools behind a reverse proxy.' --post_content='<p>Starter project content. Replace this with the architecture, decisions and lessons from your own platform.</p>' >/dev/null
  wp post create --post_type=project --post_status=publish --post_title='Network observability' --post_excerpt='A practical monitoring stack for visualising availability, traffic and infrastructure health.' --post_content='<p>Starter project content. Document your monitoring stack and public-safe diagrams here.</p>' >/dev/null
  wp post create --post_type=project --post_status=publish --post_title='Automation workshop' --post_excerpt='Reusable experiments that remove friction from backups, certificates and routine operations.' --post_content='<p>Starter project content. Add automation notes, repositories and outcomes here.</p>' >/dev/null
fi

wp rewrite flush --hard
echo "SawyerLab setup complete: $WP_URL"
