# Vue + Laravel Setup

Vue 3 components with Laravel views.

## How It Works

1. Define Vue components in `resources/components/` as `.vue` files
2. Mount in Blade templates with a `data-component` attribute:
   ```blade
   <div data-component="AComponent" data-title="Page A" data-message="Hello"></div>
   ```
3. `resources/js/app.js` dynamically imports and mounts the component

## Commands

```bash
npm run dev      # Development server
npm run build    # Build for production
```
