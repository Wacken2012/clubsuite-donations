<template>
  <div>
    <h2>Spenden</h2>
    <form @submit.prevent="create">
      <input v-model="form.user_id" placeholder="User ID" />
      <input v-model.number="form.amount" placeholder="Betrag" />
      <input v-model="form.date" type="date" />
      <input v-model="form.purpose" placeholder="Zweck" />
      <button type="submit">Speichern</button>
    </form>

    <ul>
      <li v-for="d in donations" :key="d.id">{{ d.user_id }} — {{ d.amount }}</li>
    </ul>
  </div>
</template>

<script>
export default {
  data() { return { donations: [], form: { user_id: '', amount: 0, date: '', purpose: '' } }; },
  methods: {
    async load() { const res = await fetch('/index.php/apps/clubsuite-donations/donations'); this.donations = await res.json(); },
    async create() { await fetch('/index.php/apps/clubsuite-donations/donations', { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(this.form) }); this.load(); }
  },
  mounted() { this.load(); }
}
</script>
