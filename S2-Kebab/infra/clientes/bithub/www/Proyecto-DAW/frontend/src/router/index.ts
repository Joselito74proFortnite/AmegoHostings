import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

import Login from '../views/Login.vue'
import Home from '../views/HomeView.vue'
import Memory from '../games/cartas-memory.vue'
import Preguntas from '../admin/AdminPreguntas.vue'
import Registro from '../views/Registro.vue'
import Codejack from '../games/CodeJack.vue'
import Clasificacion from '../views/Clasificacion.vue'
import DeciBit from '../games/DeciBit.vue'
import Admin from '../admin/AdminMenu.vue'
import Cartas from '../admin/AdminCartas.vue'
import Estadisticas from '../admin/AdminEstadisticas.vue'
import LogicLink from '../games/LogicLink.vue'




const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      redirect: '/login'
    },
    {
      path: '/login',
      name: 'login',
      component: Login
    },
    {
      path: '/registro',
      name: 'registro',
      component: Registro
    },
    {
      path: '/home',
      name: 'home',
      component: Home
    },
    {
      path: '/memory',
      name: 'memory',
      component: Memory
    },
    {
      path: '/codejack',
      name: 'Codejack',
      component: Codejack 
    },
    {
      path: '/logiclink',
      name: 'LogicLink',
      component: LogicLink
    },
    {
      path: '/admin',
      name: 'Admin',
      component: Admin
    },
    {
      path: '/estadisticas',
      name: 'Estadisticas',
      component: Estadisticas 
    },
    {
      path: '/cartas',
      name: 'Cartas',
      component: Cartas 
    },
    {
      path: '/decibit',
      name: 'DeciBit',
      component: DeciBit
    },

    {
      path: '/clasificacion',
      name: 'clasificacion',
      component: Clasificacion 
    },
    {
      path: '/:pathMatch(.*)*',
      redirect: '/login'
    },
    
    {
      path: '/preguntas',
      name: 'preguntas',
      component: Preguntas 
    }
  ]
})


router.beforeEach((to, from, next) => {
  const auth = useAuthStore()
  
  if (to.meta.requiereAutenticacion && !auth.rol) {
    return next('/login') 

  }
  if (to.meta.requiereAdmin && auth.rol !== 'ADMIN') {
    return next('/home') 
  }

  

 
 

  next()
})

export default router
