### Task 1: Update Auth Layout with Tailwind CDN and Design Tokens

**Files:**
- Modify: `app/Views/layouts/auth.php`

**Interfaces:**
- Produces: Base HTML layout dengan Tailwind CDN, Google Fonts, Phosphor Icons, CSS custom properties untuk semua design tokens

- [ ] **Step 1: Read current auth layout**

```php
// Current file at app/Views/layouts/auth.php
// Contents: Basic HTML5 with Bootstrap 5.3.0 CDN, gray background, centered content
```

- [ ] **Step 2: Replace entire auth.php with new layout**

```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Toko Sinar Laris</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        canvas: '#FFFFFF',
                        surface: '#F7F6F3',
                        border: '#EAEAEA',
                        'text-primary': '#111111',
                        'text-secondary': '#787774',
                        'pale-red': { bg: '#FDEBEC', text: '#9F2F2D' },
                        'pale-green': { bg: '#EDF3EC', text: '#346538' },
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'Instrument Serif', 'serif'],
                        sans: ['Helvetica Neue', 'SF Pro Display', 'Switzer', 'sans-serif'],
                        mono: ['SF Mono', 'JetBrains Mono', 'monospace'],
                    },
                    borderRadius: {
                        sm: '4px',
                        md: '8px',
                        lg: '12px',
                    },
                }
            }
        }
    </script>

    <!-- Google Fonts: Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Design Tokens & Base Styles -->
    <style>
        :root {
            --color-canvas: #FFFFFF;
            --color-surface: #F7F6F3;
            --color-border: #EAEAEA;
            --color-text-primary: #111111;
            --color-text-secondary: #787774;
            --color-pale-red-bg: #FDEBEC;
            --color-pale-red-text: #9F2F2D;
            --color-pale-green-bg: #EDF3EC;
            --color-pale-green-text: #346538;
            --font-serif: 'Playfair Display', 'Instrument Serif', serif;
            --font-sans: 'Helvetica Neue', 'SF Pro Display', 'Switzer', sans-serif;
            --font-mono: 'SF Mono', 'JetBrains Mono', monospace;
            --radius-sm: 4px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --shadow-none: 0 0 0 transparent;
            --shadow-subtle: 0 2px 8px rgba(0,0,0,0.04);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-sans);
            color: var(--color-text-primary);
            background: var(--color-canvas);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* Form Fade-in Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 600ms cubic-bezier(0.16, 1, 0.3, 1) forwards;
            animation-delay: 100ms;
            opacity: 0;
        }

        /* Ambient Blob Animation */
        @keyframes drift {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            25% {
                transform: translate(30px, -20px) scale(1.05);
            }
            50% {
                transform: translate(-20px, 30px) scale(0.95);
            }
            75% {
                transform: translate(20px, 20px) scale(1.02);
            }
        }

        .ambient-blob {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .ambient-blob::before {
            content: '';
            position: absolute;
            top: 30%;
            left: 30%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(0,0,0,0.03) 0%, transparent 70%);
            border-radius: 50%;
            animation: drift 25s ease-in-out infinite;
        }

        /* Input Transitions */
        .input-field {
            transition: border-color 200ms ease, box-shadow 200ms ease;
        }

        .input-field:hover {
            border-color: #CCCCCC;
        }

        .input-field:focus {
            border-color: var(--color-text-primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(17, 17, 17, 0.05);
        }

        /* Button Transitions */
        .btn-primary {
            transition: background-color 200ms ease, transform 150ms ease;
        }

        .btn-primary:hover {
            background-color: #333333;
        }

        .btn-primary:active {
            transform: scale(0.98);
        }

        /* Custom Checkbox */
        .custom-checkbox {
            appearance: none;
            width: 16px;
            height: 16px;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-sm);
            background: var(--color-canvas);
            cursor: pointer;
            transition: all 150ms ease;
        }

        .custom-checkbox:checked {
            background: var(--color-text-primary);
            border-color: var(--color-text-primary);
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 16 16' fill='white' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12.207 4.793a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0l-2-2a1 1 0 011.414-1.414L6.5 9.086l4.293-4.293a1 1 0 011.414 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: center;
            background-size: 10px;
        }

        .custom-checkbox:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(17, 17, 17, 0.05);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .split-layout {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <?= $this->renderSection('content') ?>
</body>
</html>
```

- [ ] **Step 3: Verify layout file is updated**

Open `app/Views/layouts/auth.php` and confirm:
- Tailwind CDN script is present
- Google Fonts (Playfair Display) is loaded
- Phosphor Icons is loaded
- CSS custom properties are defined in `:root`
- Animations (`fadeInUp`, `drift`) are defined
- No Bootstrap references remain

- [ ] **Step 4: Commit**

```bash
git add app/Views/layouts/auth.php
git commit -m "feat: update auth layout with Tailwind CDN and design tokens"
```
