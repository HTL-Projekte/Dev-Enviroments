FROM mcr.microsoft.com/devcontainers/dotnet:1-9.0

# Zusätzliche System-Tools installieren
RUN apt-get update && apt-get install -y \
    curl \
    git \
    wget \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# .NET EF Core Tools global installieren
RUN dotnet tool install --global dotnet-ef

# PATH für globale Tools erweitern
ENV PATH="$PATH:/home/vscode/.dotnet/tools"

WORKDIR /workspace
