import { createApp } from 'vue'

const components = import.meta.glob('../components/*.vue')

for (const appElement of document.querySelectorAll('[data-component]')) {
  const componentName = appElement.getAttribute('data-component')
  if (!componentName) continue

  const importer = components[`../components/${componentName}.vue`]
  if (!importer) continue

  importer().then(({ default: Component }) => {
    const props = {}
    for (const [key, value] of Object.entries(appElement.dataset)) {
      if (key !== 'component') {
        try {
          props[key] = JSON.parse(value)
        } catch {
          props[key] = value
        }
      }
    }

    createApp(Component, props).mount(appElement)
  })
}
