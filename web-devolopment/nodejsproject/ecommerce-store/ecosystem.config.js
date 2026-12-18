module.exports = {
  apps: [
    {
      name: 'ecommerce-backend',
      script: './index.js',
      instances: 'max', // Aapke computer/server ke jitne CPU cores hain, sabhi ka use karega
      exec_mode: 'cluster', // Cluster mode enable karna
      env: {
        NODE_ENV: 'production',
        PORT: 4000,
      },
    },
  ],
};