<template>
  <div>
    <form @submit.prevent="createTask">
      <input v-model="title" placeholder="Task title" />

      <select v-model="status">
        <option value="pending">Pending</option>
        <option value="in_progress">In Progress</option>
        <option value="completed">Completed</option>
      </select>

      <button>Add Task</button>
    </form>

    <ul>
      <li v-for="task in tasks" :key="task.id">
        <strong>{{ task.title }}</strong>

        <select
          :value="task.status"
          @change="updateStatus(task.id, $event.target.value)"
        >
          <option value="pending">Pending</option>
          <option value="in_progress">In Progress</option>
          <option value="completed">Completed</option>
        </select>

        <button @click="deleteTask(task.id)">Delete</button>
      </li>
    </ul>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const tasks = ref([]);
const title = ref('');
const status = ref('pending');

const fetchTasks = async () => {
  const res = await fetch('api/tasks');
  const json = await res.json();
  tasks.value = json.data;
};

const createTask = async () => {
  await fetch('api/tasks', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      title: title.value,
      status: status.value,
    }),
  });

  title.value = '';
  status.value = 'pending';
  fetchTasks();
};

const updateStatus = async (id, newStatus) => {
  await fetch(`api/tasks/${id}`, {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ status: newStatus }),
  });

  fetchTasks();
};

const deleteTask = async (id) => {
  await fetch(`api/tasks/${id}`, { method: 'DELETE' });
  fetchTasks();
};

onMounted(fetchTasks);
</script>
