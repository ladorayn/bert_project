# BERT Design System

A comprehensive Vue.js component library for BERT Community applications.

## Overview

The BERT Design System provides a consistent, accessible, and modern UI component library built with Vue.js. It includes a complete color palette, typography system, spacing utilities, and a full set of reusable components.

## Quick Start

### Import Individual Components

```javascript
import { BertButton, BertInput, BertCard } from '@/components/ui'

// Or import individually
import BertButton from '@/components/ui/Button.vue'
```

### Include Design System CSS

Make sure to include the design system CSS in your main application:

```javascript
// In your main.js or App.vue
import '@/styles/design-system.css'
```

## Components

### Button

Versatile button component with multiple variants, sizes, and states.

```vue
<template>
  <bert-button variant="primary" size="lg" @click="handleClick">
    Click Me
  </bert-button>
</template>
```

**Props:**
- `variant`: primary, secondary, accent, success, warning, error, neutral, ghost, outline
- `size`: xs, sm, md, lg, xl
- `disabled`: boolean
- `loading`: boolean
- `fullWidth`: boolean
- `iconLeft`: boolean
- `iconRight`: boolean
- `type`: button, submit, reset

### Input

Form input component with validation states and icons.

```vue
<template>
  <bert-input
    label="Email"
    type="email"
    placeholder="Enter your email"
    v-model="email"
    :required="true"
    :error="emailError"
  />
</template>
```

**Props:**
- `value`: string/number
- `type`: text, email, password, etc.
- `label`: string
- `placeholder`: string
- `size`: sm, md, lg
- `disabled`: boolean
- `readonly`: boolean
- `required`: boolean
- `error`: string
- `hint`: string
- `iconLeft`: boolean
- `iconRight`: boolean

### Card

Container component for grouping related content.

```vue
<template>
  <bert-card title="Card Title" variant="elevated" :hoverable="true">
    <p>Card content goes here</p>
    
    <template #footer>
      <bert-button>Action</bert-button>
    </template>
  </bert-card>
</template>
```

**Props:**
- `title`: string
- `variant`: default, elevated, outlined, filled
- `size`: sm, md, lg
- `noPadding`: boolean
- `hoverable`: boolean

### Badge

Small status indicators and labels.

```vue
<template>
  <bert-badge variant="success" :pill="true">
    Active
  </bert-badge>
</template>
```

**Props:**
- `variant`: primary, secondary, accent, success, warning, error, neutral
- `size`: sm, md, lg
- `outline`: boolean
- `pill`: boolean

### Alert

Contextual feedback messages.

```vue
<template>
  <bert-alert
    variant="warning"
    title="Warning"
    message="Please review this information"
    :closable="true"
    @close="handleClose"
  />
</template>
```

**Props:**
- `visible`: boolean
- `variant`: primary, success, warning, error, neutral
- `title`: string
- `message`: string
- `closable`: boolean
- `showIcon`: boolean
- `outline`: boolean

### Loading

Loading spinners and indicators.

```vue
<template>
  <bert-loading
    size="lg"
    text="Loading..."
    :overlay="true"
  />
</template>
```

**Props:**
- `text`: string
- `size`: sm, md, lg, xl
- `variant`: primary, secondary, neutral
- `overlay`: boolean
- `fullscreen`: boolean

### Modal

Dialog and modal windows.

```vue
<template>
  <bert-modal
    :visible="showModal"
    title="Modal Title"
    size="lg"
    @close="showModal = false"
  >
    <p>Modal content</p>
    
    <template #footer>
      <bert-button @click="showModal = false">Close</bert-button>
    </template>
  </bert-modal>
</template>
```

**Props:**
- `visible`: boolean
- `title`: string
- `size`: sm, md, lg, xl, full
- `closable`: boolean
- `closeOnOverlay`: boolean

## Design Tokens

### Colors

The design system includes comprehensive color palettes:

- **Primary**: Blue tones for main actions
- **Secondary**: Purple tones for secondary actions
- **Accent**: Orange tones for highlights
- **Success**: Green tones for positive states
- **Warning**: Yellow tones for caution
- **Error**: Red tones for errors
- **Neutral**: Gray tones for text and backgrounds

Each color has 10 shades (50-900) available as CSS custom properties:

```css
var(--primary-500)
var(--secondary-600)
var(--neutral-100)
```

### Typography

Font sizes and weights are available as CSS custom properties:

```css
var(--text-xs)    /* 12px */
var(--text-sm)    /* 14px */
var(--text-base)  /* 16px */
var(--text-lg)    /* 18px */
var(--text-xl)    /* 20px */
var(--text-2xl)   /* 24px */
var(--text-3xl)   /* 30px */
var(--text-4xl)   /* 36px */
var(--text-5xl)   /* 48px */

var(--font-light)     /* 300 */
var(--font-normal)    /* 400 */
var(--font-medium)    /* 500 */
var(--font-semibold)  /* 600 */
var(--font-bold)      /* 700 */
var(--font-extrabold) /* 800 */
```

### Spacing

Consistent spacing scale:

```css
var(--space-1)   /* 4px */
var(--space-2)   /* 8px */
var(--space-3)   /* 12px */
var(--space-4)   /* 16px */
var(--space-5)   /* 20px */
var(--space-6)   /* 24px */
var(--space-8)   /* 32px */
var(--space-10)  /* 40px */
var(--space-12)  /* 48px */
var(--space-16)  /* 64px */
var(--space-20)  /* 80px */
var(--space-24)  /* 96px */
```

### Border Radius

```css
var(--radius-none)  /* 0 */
var(--radius-sm)    /* 2px */
var(--radius-base)  /* 4px */
var(--radius-md)    /* 6px */
var(--radius-lg)    /* 8px */
var(--radius-xl)    /* 12px */
var(--radius-2xl)   /* 16px */
var(--radius-3xl)   /* 24px */
var(--radius-full)  /* 9999px */
```

### Shadows

```css
var(--shadow-sm)
var(--shadow-base)
var(--shadow-md)
var(--shadow-lg)
var(--shadow-xl)
var(--shadow-2xl)
```

## Utility Classes

The design system includes utility classes for common styling needs:

### Text Colors
```css
.text-primary
.text-secondary
.text-success
.text-error
```

### Background Colors
```css
.bg-primary
.bg-secondary
.bg-neutral
```

### Typography
```css
.text-xs, .text-sm, .text-base, .text-lg, .text-xl
.font-light, .font-normal, .font-medium, .font-semibold, .font-bold
```

### Spacing
```css
.p-1, .p-2, .p-3, .p-4, .p-5, .p-6, .p-8
.m-1, .m-2, .m-3, .m-4, .m-5, .m-6, .m-8
```

### Border Radius
```css
.rounded-none, .rounded-sm, .rounded, .rounded-md, .rounded-lg, .rounded-xl, .rounded-full
```

### Shadows
```css
.shadow-sm, .shadow, .shadow-md, .shadow-lg, .shadow-xl, .shadow-2xl
```

## Best Practices

1. **Consistency**: Always use design tokens instead of hardcoded values
2. **Accessibility**: All components include proper ARIA attributes and keyboard navigation
3. **Responsive**: Components are mobile-first and responsive by default
4. **Performance**: Components are optimized for Vue.js reactivity
5. **Customization**: Use CSS custom properties for easy theming

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## Contributing

When adding new components:

1. Follow the existing naming convention (`Bert` prefix)
2. Include comprehensive prop validation
3. Add proper TypeScript support if applicable
4. Include accessibility features
5. Write comprehensive documentation
6. Add examples to the showcase

## Showcase

Visit `/components` route to see all components in action with interactive examples.