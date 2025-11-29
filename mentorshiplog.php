HTML
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="utf-8" />
 <meta name="viewport" content="width=device-width, initial-scale=1" />
 <title>Mentorship Work Log — Capital Mentors</title>
 <link rel="stylesheet" href="userstory222.css" />
</head>
<body>
 <header class="site-header">
   <div class="container nav">
     <div class="brand">Capital Mentors</div>
     <nav class="nav-links" aria-label="Primary">
       <a href="#log-form">Log Activity</a>
       <a href="#my-log">My Log</a>
       <a href="#report">Report</a>
     </nav>
   </div>
 </header>


 <main class="container">
   <!-- Summary -->
   <section class="summary" id="report" aria-labelledby="summary-heading">
     <h1 id="summary-heading">Mentorship Work Summary</h1>
     <div class="cards">
       <div class="card">
         <div class="card-kicker">Total Entries</div>
         <div class="card-value" id="statCount">0</div>
       </div>
       <div class="card">
         <div class="card-kicker">Total Hours</div>
         <div class="card-value" id="statHours">0.0</div>
       </div>
       <div class="card">
         <div class="card-kicker">Pending Approval</div>
         <div class="card-value" id="statPending">0</div>
       </div>
     </div>
     <div class="report-actions">
       <button class="btn" id="exportCsvBtn">Download CSV</button>
       <button class="btn outline" onclick="window.print()">Print / Save PDF</button>
     </div>
   </section>


   <!-- Log form -->
   <section id="log-form" class="panel" aria-labelledby="form-heading">
     <h2 id="form-heading">Add / Edit Mentorship Work</h2>
     <form id="entryForm">
       <input type="hidden" id="entryId" />
       <div class="grid-2">
         <div class="form-group">
           <label for="term">Term<span aria-hidden="true">*</span></label>
           <select id="term" required>
             <option value="">Select term</option>
             <option>Fall 2024</option>
             <option>Spring 2025</option>
             <option>Summer 2025</option>
             <option>Fall 2025</option>
           </select>
         </div>
         <div class="form-group">
           <label for="relationshipType">Relationship Type<span aria-hidden="true">*</span></label>
           <select id="relationshipType" required>
             <option value="">Select</option>
             <option>Mentor</option>
             <option>Mentee</option>
             <option>Peer Mentor</option>
             <option>Teaching Mentor</option>
             <option>Research Mentor</option>
           </select>
         </div>
       </div>


       <div class="grid-3">
         <div class="form-group">
           <label for="partnerName">Partner Name (Mentor/Mentee)<span aria-hidden="true">*</span></label>
           <input id="partnerName" type="text" placeholder="e.g., Anisa Waseem" required />
         </div>
         <div class="form-group">
           <label for="partnerEmail">Partner Email</label>
           <input id="partnerEmail" type="email" placeholder="name@gwu.edu" />
         </div>
         <div class="form-group">
           <label for="approverEmail">Approver Email (for credit)</label>
           <input id="approverEmail" type="email" placeholder="program director / PI" />
         </div>
       </div>


       <div class="grid-3">
         <div class="form-group">
           <label for="date">Date<span aria-hidden="true">*</span></label>
           <input id="date" type="date" required />
         </div>
         <div class="form-group">
           <label for="hours">Hours<span aria-hidden="true">*</span></label>
           <input id="hours" type="number" step="0.1" min="0" placeholder="e.g., 1.5" required />
         </div>
         <div class="form-group">
           <label for="status">Status<span aria-hidden="true">*</span></label>
           <select id="status" required>
             <option>Logged</option>
             <option>Pending Approval</option>
             <option>Approved</option>
             <option>Rejected</option>
           </select>
         </div>
       </div>


       <div class="form-group">
         <label for="activity">Activity Description<span aria-hidden="true">*</span></label>
         <textarea id="activity" rows="3" placeholder="What did you do? e.g., weekly check-in, resume review, lab onboarding…" required></textarea>
       </div>


       <div class="grid-2">
         <div class="form-group">
           <label for="outcomes">Outcomes / Deliverables</label>
           <textarea id="outcomes" rows="2" placeholder="e.g., updated CV, study plan, onboarding manual"></textarea>
         </div>
         <div class="form-group">
           <label for="evidenceUrl">Evidence / Link</label>
           <input id="evidenceUrl" type="url" placeholder="Link to doc, slide deck, repo, etc." />
         </div>
       </div>


       <div class="grid-2">
         <div class="form-group">
           <label for="goal">Goal (optional)</label>
           <input id="goal" type="text" placeholder="e.g., prepare grad school statement" />
         </div>
         <div class="form-group">
           <label for="goalStatus">Goal Status</label>
           <select id="goalStatus">
             <option>Not Set</option>
             <option>In Progress</option>
             <option>Completed</option>
           </select>
         </div>
       </div>


       <div class="actions">
         <button type="submit" class="btn">Save Entry</button>
         <button type="button" class="btn ghost" id="resetBtn">Reset</button>
       </div>
     </form>
     <p class="hint">
       Files can’t be stored without a server here, but you can paste links to Google Drive, OneDrive, GitHub, etc.
     </p>
   </section>


   <!-- Log list + filters -->
   <section id="my-log" class="panel" aria-labelledby="log-heading">
     <div class="panel-head">
       <h2 id="log-heading">My Log</h2>
       <div class="filters">
         <select id="filterTerm" aria-label="Filter by term">
           <option value="">All Terms</option>
         </select>
         <select id="filterStatus" aria-label="Filter by status">
           <option value="">All Statuses</option>
           <option>Logged</option>
           <option>Pending Approval</option>
           <option>Approved</option>
           <option>Rejected</option>
         </select>
         <input id="searchText" type="search" placeholder="Search activity/partner…" aria-label="Search" />
         <button class="btn ghost" id="clearFilters">Clear</button>
       </div>
     </div>


     <div class="table-wrap">
       <table class="log-table" id="logTable">
         <thead>
           <tr>
             <th>Date</th>
             <th>Term</th>
             <th>Type</th>
             <th>Partner</th>
             <th>Hours</th>
             <th>Status</th>
             <th>Activity</th>
             <th>Evidence</th>
             <th>Actions</th>
           </tr>
         </thead>
         <tbody><!-- rows injected by JS --></tbody>
       </table>
     </div>
   </section>
 </main>


 <footer class="site-footer">
   <div class="container">
     <p>&copy; 2025 Capital Mentors — George Washington University</p>
   </div>
 </footer>


 <script>
   /* ===== Simple data layer (localStorage) ===== */
   const LS_KEY = "cm_masters_log_v1";


   const el = (id) => document.getElementById(id);
   const $tbody = document.querySelector("#logTable tbody");


   const defaultStatuses = ["Logged","Pending Approval","Approved","Rejected"];


   function loadData() {
     try {
       return JSON.parse(localStorage.getItem(LS_KEY)) || [];
     } catch {
       return [];
     }
   }
   function saveData(data) {
     localStorage.setItem(LS_KEY, JSON.stringify(data));
   }


   function uid() {
     return "id_" + Math.random().toString(36).slice(2,10);
   }


   /* ===== Renderers ===== */
   function refreshStats(data) {
     el("statCount").textContent = data.length;
     const hours = data.reduce((sum, r) => sum + Number(r.hours || 0), 0);
     el("statHours").textContent = hours.toFixed(1);
     el("statPending").textContent = data.filter(r => r.status === "Pending Approval").length;
   }


   function renderTermsFilter(data) {
     const terms = [...new Set(data.map(r => r.term))].filter(Boolean).sort().reverse();
     const select = el("filterTerm");
     const current = select.value;
     select.innerHTML = '<option value="">All Terms</option>' + terms.map(t => `<option>${t}</option>`).join("");
     if ([...select.options].some(o => o.value === current)) select.value = current;
   }


   function chip(status) {
     const cls = {
       "Logged": "chip",
       "Pending Approval": "chip warn",
       "Approved": "chip ok",
       "Rejected": "chip bad"
     }[status] || "chip";
     return `<span class="${cls}">${status}</span>`;
   }


   function matchesFilters(row) {
     const termF = el("filterTerm").value;
     const statF = el("filterStatus").value;
     const q = el("searchText").value.trim().toLowerCase();


     if (termF && row.term !== termF) return false;
     if (statF && row.status !== statF) return false;


     const text = [
       row.partnerName, row.activity, row.relationshipType, row.evidenceUrl, row.outcomes
     ].join(" ").toLowerCase();


     return !q || text.includes(q);
   }


   function renderTable() {
     const data = loadData();
     renderTermsFilter(data);
     refreshStats(data);


     const rows = data
       .filter(matchesFilters)
       .sort((a,b) => (a.date||"") < (b.date||"") ? 1 : -1)
       .map(r => `
         <tr>
           <td>${r.date || ""}</td>
           <td>${r.term || ""}</td>
           <td>${r.relationshipType || ""}</td>
           <td>
             <div class="tiny">${r.partnerName || ""}</div>
             ${r.partnerEmail ? `<div class="tiny muted">${r.partnerEmail}</div>` : ""}
           </td>
           <td>${Number(r.hours||0).toFixed(1)}</td>
           <td>${chip(r.status)}</td>
           <td>
             <div class="tiny">${r.activity || ""}</div>
             ${r.outcomes ? `<div class="tiny muted">Outcome: ${r.outcomes}</div>` : ""}
             ${r.goal ? `<div class="tiny muted">Goal: ${r.goal} (${r.goalStatus})</div>` : ""}
           </td>
           <td>${r.evidenceUrl ? `<a class="link" href="${r.evidenceUrl}" target="_blank" rel="noopener">Link</a>` : ""}</td>
           <td class="actions">
             <button class="btn tiny" onclick="editEntry('${r.id}')">Edit</button>
             <button class="btn tiny danger" onclick="deleteEntry('${r.id}')">Delete</button>
           </td>
         </tr>
       `).join("");


     $tbody.innerHTML = rows || `<tr><td colspan="9" class="muted">No entries yet.</td></tr>`;
   }


   /* ===== CRUD ===== */
   function formToObj() {
     return {
       id: el("entryId").value || uid(),
       term: el("term").value.trim(),
       relationshipType: el("relationshipType").value.trim(),
       partnerName: el("partnerName").value.trim(),
       partnerEmail: el("partnerEmail").value.trim(),
       approverEmail: el("approverEmail").value.trim(),
       date: el("date").value,
       hours: Number(el("hours").value || 0),
       status: el("status").value,
       activity: el("activity").value.trim(),
       outcomes: el("outcomes").value.trim(),
       evidenceUrl: el("evidenceUrl").value.trim(),
       goal: el("goal").value.trim(),
       goalStatus: el("goalStatus").value
     };
   }


   function fillForm(r) {
     el("entryId").value = r.id || "";
     el("term").value = r.term || "";
     el("relationshipType").value = r.relationshipType || "";
     el("partnerName").value = r.partnerName || "";
     el("partnerEmail").value = r.partnerEmail || "";
     el("approverEmail").value = r.approverEmail || "";
     el("date").value = r.date || "";
     el("hours").value = r.hours || "";
     el("status").value = r.status || "Logged";
     el("activity").value = r.activity || "";
     el("outcomes").value = r.outcomes || "";
     el("evidenceUrl").value = r.evidenceUrl || "";
     el("goal").value = r.goal || "";
     el("goalStatus").value = r.goalStatus || "Not Set";
   }


   function resetForm() {
     fillForm({status:"Logged", goalStatus:"Not Set"});
     el("term").focus();
   }


   function editEntry(id) {
     const data = loadData();
     const r = data.find(x => x.id === id);
     if (r) {
       fillForm(r);
       window.scrollTo({top: 0, behavior: "smooth"});
     }
   }


   function deleteEntry(id) {
     if (!confirm("Delete this entry?")) return;
     const data = loadData().filter(x => x.id !== id);
     saveData(data);
     renderTable();
   }


   document.getElementById("entryForm").addEventListener("submit", (e) => {
     e.preventDefault();
     const obj = formToObj();


     if (!obj.term || !obj.relationshipType || !obj.partnerName || !obj.date || obj.hours <= 0 || !obj.activity) {
       alert("Please complete required fields (Term, Type, Partner, Date, Hours, Activity).");
       return;
     }


     const data = loadData();
     const idx = data.findIndex(x => x.id === obj.id);
     if (idx >= 0) data[idx] = obj; else data.push(obj);
     saveData(data);
     resetForm();
     renderTable();
   });


   document.getElementById("resetBtn").addEventListener("click", resetForm);


   /* ===== Filters ===== */
   ["filterTerm","filterStatus","searchText"].forEach(id => {
     el(id).addEventListener("input", renderTable);
   });
   el("clearFilters").addEventListener("click", () => {
     el("filterTerm").value = "";
     el("filterStatus").value = "";
     el("searchText").value = "";
     renderTable();
   });


   /* ===== CSV Export ===== */
   function toCSV(data) {
     const headers = [
       "date","term","relationshipType","partnerName","partnerEmail","approverEmail",
       "hours","status","activity","outcomes","evidenceUrl","goal","goalStatus"
     ];
     const lines = [headers.join(",")];
     data.forEach(r => {
       const row = headers.map(h => {
         const val = (r[h] ?? "").toString().replace(/"/g,'""');
         return `"${val}"`;
       }).join(",");
       lines.push(row);
     });
     return lines.join("\n");
   }


   function downloadFile(name, content, mime="text/csv") {
     const blob = new Blob([content], {type: mime});
     const a = document.createElement("a");
     a.href = URL.createObjectURL(blob);
     a.download = name;
     document.body.appendChild(a);
     a.click();
     URL.revokeObjectURL(a.href);
     a.remove();
   }


   el("exportCsvBtn").addEventListener("click", () => {
     const data = loadData().filter(matchesFilters);
     const csv = toCSV(data);
     downloadFile("mentorship_log.csv", csv);
   });


   /* ===== Init ===== */
   resetForm();
   renderTable();
 </script>
</body>
</html>