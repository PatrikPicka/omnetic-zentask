module.exports = {
  testEnvironment: 'jsdom',
  // Polyfills first (before any module is imported), then matchers and per-test hooks.
  setupFiles: ['<rootDir>/src/test/polyfills.ts'],
  setupFilesAfterEnv: ['<rootDir>/src/setupTests.ts'],
};
