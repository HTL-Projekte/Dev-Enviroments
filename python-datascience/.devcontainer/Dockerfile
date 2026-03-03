FROM mcr.microsoft.com/devcontainers/python:1-3.12

# System-Abhängigkeiten installieren
RUN apt-get update && apt-get install -y \
    curl \
    git \
    wget \
    build-essential \
    libffi-dev \
    libssl-dev \
    && rm -rf /var/lib/apt/lists/*

# Python Data-Science-Pakete installieren
COPY requirements.txt /tmp/requirements.txt
RUN pip install --no-cache-dir --upgrade pip \
    && pip install --no-cache-dir -r /tmp/requirements.txt

WORKDIR /workspace
