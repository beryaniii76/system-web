# Stage 1: Build Angular app
FROM node:20-alpine AS build

# Set working directory
WORKDIR /app

# Copy package files first (better caching)
COPY package*.json ./

# Install dependencies
RUN npm install

# Copy the rest of the app
COPY . .

# Expose dev server port
EXPOSE 4200

# Run Angular dev server
CMD ["npm", "run", "start", "--", "--host", "0.0.0.0", "--poll", "2000"]
