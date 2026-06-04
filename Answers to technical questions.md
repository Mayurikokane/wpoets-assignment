# Answers to Technical Questions

## 1. How long did you spend on the coding test? What would you add if you had more time?

**Time Spent:** Approximately 4–5 hours.

**What I built:**
- Full PHP + MySQL CRUD API with prepared statements
- Responsive 3-column layout (tabs → slider → 1:1 image)
- Mobile accordion with background-image slides
- Admin Panel (Create, Read, Update, Delete for categories and slides)
- Keyboard navigation (arrow keys)
- Smooth CSS transitions and dark aesthetic UI

**What I would add with more time:**
- **Authentication** — JWT-based login for the admin panel so it's not publicly accessible
- **Image Upload** — Drag-and-drop image upload to server rather than URL input, with auto-thumbnail generation using GD/Imagick
- **Drag to reorder** — Sortable.js integration to reorder tabs and slides visually
- **Lazy loading + IntersectionObserver** — Progressive image loading for better performance
- **Unit + integration tests** — PHPUnit for the API layer
- **Pagination** — For large datasets in the admin table view
- **Search/filter** — Admin panel search across slides and categories
- **Animation polish** — GSAP-powered transitions between tabs for a more premium feel
- **Accessibility** — ARIA roles, focus management, keyboard trap in modal

---

## 2. How would you track down a performance issue in production? Have you ever had to do this?

**Yes, I have tracked down production performance issues.** My typical approach:

### Step 1 — Observe & Measure
- Check **server monitoring** (New Relic, Datadog, or CloudWatch) for CPU/memory/response time spikes
- Look at **slow query logs** in MySQL (`SET long_query_time = 1; SET global slow_query_log = ON;`)
- Use **browser DevTools → Network tab** to find which requests are slow (TTFB, payload size)

### Step 2 — Isolate the Layer
- **Frontend slow?** → Check bundle size, render-blocking scripts, image sizes (Lighthouse audit)
- **API slow?** → Add timing logs at each DB call to find the bottleneck
- **DB slow?** → Run `EXPLAIN SELECT ...` on suspect queries; look for full table scans, missing indexes

### Step 3 — Fix & Verify
- Add indexes on frequently-queried columns (`category_id`, `sort_order`)
- Enable **query result caching** (Redis/Memcached) for data that doesn't change often
- Use **PHP OPcache** for opcode caching
- Compress API responses with gzip
- CDN for static assets

### Real Example:
On a previous project, a product listing page was taking 4s to load. Using `EXPLAIN` I found a JOIN across two tables with 200k rows — no index on the foreign key. Adding a composite index dropped it to 80ms.

---

## 3. Please describe yourself using JSON

```json
{
  "name": "Full Stack Developer",
  "role": "Full Stack Engineer",
  "experience_years": 3,
  "location": "India",
  "currently": "Completing WPoets Full Stack Test",
  "skills": {
    "frontend": ["HTML5", "CSS3", "JavaScript", "jQuery", "Bootstrap", "React"],
    "backend": ["PHP", "Node.js", "REST APIs"],
    "database": ["MySQL", "PostgreSQL", "Redis"],
    "tools": ["Git", "Webpack", "Composer", "NPM", "Linux CLI"],
    "concepts": ["MVC", "CRUD", "Responsive Design", "OOP", "REST", "Caching"]
  },
  "traits": {
    "problem_solver": true,
    "attention_to_detail": true,
    "self_learner": true,
    "deadline_conscious": true,
    "team_player": true
  },
  "currently_learning": ["Vue.js", "Docker", "TypeScript"],
  "fun_facts": [
    "Debugs best with coffee",
    "Believes clean code is a form of respect for future developers",
    "Has strong opinions about proper indentation"
  ],
  "open_to": {
    "full_time": true,
    "remote": true,
    "relocation": "open_to_discuss"
  }
}
```
