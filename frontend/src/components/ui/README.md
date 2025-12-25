# Dashboard UI Components

This folder contains the UI components for the dashboard layout system.

## Components

### 1. DashboardLayout.vue (AppDashboardLayout)
Main layout wrapper that handles responsive behavior between desktop and mobile views.

**Usage:**
```vue
<template>
  <DashboardLayout>
    <!-- Your page content goes here -->
    <div class="page-content">
      <h1>Page Title</h1>
      <p>Your content...</p>
    </div>
  </DashboardLayout>
</template>

<script>
import AppDashboardLayout from '@/components/ui/DashboardLayout.vue';

export default {
  components: {
    DashboardLayout: AppDashboardLayout
  }
};
</script>
```

### 2. Sidebar.vue (DashboardSidebar)
Desktop sidebar navigation with user profile, search, and menu items.

**Features:**
- User profile section with avatar and info
- Search functionality
- Navigation menu with active states
- Sign out functionality

### 3. BottomNavigation.vue (MobileBottomNavigation)
Mobile bottom navigation with main menu items.

**Features:**
- 4 main navigation items (Beranda, Event, Campaign, Points)
- Active state indicators
- Touch-friendly design
- Only visible on mobile devices

### 4. UserAvatar.vue (AppUserAvatar)
Reusable user avatar component with fallback to initials.

**Props:**
- `src`: Image source URL
- `alt`: Alt text for image
- `name`: User name (used for initials fallback)
- `size`: Avatar size in pixels (default: 50)

## Responsive Behavior

- **Desktop (>768px)**: Shows sidebar on the left, main content on the right
- **Mobile (≤768px)**: Shows mobile header with hamburger menu, bottom navigation, and overlay sidebar

## Navigation Items

The navigation includes:
- **Beranda** (Home) - `/user/home`
- **Event** - `/user/event`
- **Campaign** - `/user/campaign`
- **Points** - `/user/reward`
- **FAQ** - `/faq`
- **Notifikasi** - `/user/profile`
- **Sign Out** - Logout functionality

## Styling

All components use:
- Consistent color scheme with `#ffc107` (yellow) as primary color
- Smooth transitions and hover effects
- Material Design Icons (MDI)
- Responsive design principles
- Accessibility considerations (focus states, proper contrast)