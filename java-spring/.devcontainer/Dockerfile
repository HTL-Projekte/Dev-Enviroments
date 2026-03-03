FROM mcr.microsoft.com/devcontainers/java:1-21

# Zusätzliche System-Tools installieren
RUN apt-get update && apt-get install -y \
    curl \
    git \
    wget \
    unzip \
    postgresql-client \
    && rm -rf /var/lib/apt/lists/*

# Spring Boot CLI installieren (optional)
RUN curl -s "https://get.sdkman.io" | bash \
    && bash -c "source /home/vscode/.sdkman/bin/sdkman-init.sh"

WORKDIR /workspace
