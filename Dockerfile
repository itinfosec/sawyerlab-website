FROM node:22-alpine AS build
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
ARG VITE_GITHUB_USERNAME=""
ARG VITE_STATUS_URL=""
ENV VITE_GITHUB_USERNAME=$VITE_GITHUB_USERNAME
ENV VITE_STATUS_URL=$VITE_STATUS_URL
RUN npm run build

FROM nginx:1.27-alpine
RUN apk add --no-cache gettext
COPY nginx/default.conf.template /etc/nginx/templates/default.conf.template
COPY --from=build /app/dist /usr/share/nginx/html
COPY private /usr/share/nginx/private
EXPOSE 8080
HEALTHCHECK --interval=30s --timeout=3s --start-period=10s --retries=3 CMD wget -qO- http://127.0.0.1:8080/healthz || exit 1
