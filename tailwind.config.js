import daisyui from "daisyui";

export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",

    "./resources/views/filament/**/*.blade.php",
    "./vendor/filament/**/*.blade.php",
    "./app/Filament/**/*.php",
  ],
  theme: { extend: {} },
  plugins: [daisyui],
};
