<style>
.icons {
  display: flex;
  gap: 10px;
  align-items: center;
}

.icon-circle {
  background-color: #e0e0e0; /* light gray */
  border-radius: 50%;
  width: 40px;
  height: 40px;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 18px;
  cursor: pointer;
  transition: background-color 0.2s ease;
}

.icon-circle:hover {
  background-color: #d5d5d5; /* slightly darker on hover */
}
</style>
<div class="header">
  <input type="text" id="searchInput" placeholder="Search...">
  <div class="icons">
    <div class="icon-circle">👤</div>
    <div class="icon-circle">🔔</div>
    <div class="icon-circle">⚙️</div>
  </div>
</div>
