<template>

<div class="app">

    <!-- NAVBAR -->
    <header class="navbar">

        <div class="logo">
            📚 Librería Virtual
        </div>

        <div class="nav-text">
            Laravel + Vue.js
        </div>

    </header>

    <!-- HERO -->
    <section class="hero">

        <div class="overlay">

            <h1>
                Explora tu colección de libros
            </h1>

            <p>
                Administra tu inventario de forma moderna y elegante
            </p>

        </div>

    </section>

    <div class="container">

        <!-- FORMULARIO -->
        <div class="form-card">

            <div class="form-header">

                <h2>Registrar Libro</h2>

                <p>
                    Agrega nuevos libros al catálogo
                </p>

            </div>

            <form @submit.prevent="saveBook">

                <div class="form-grid">

                    <div class="input-group">

                        <label>Nombre del Libro</label>

                        <input
                            v-model="form.name"
                            type="text"
                            placeholder="Ej: Harry Potter"
                        >

                    </div>

                    <div class="input-group">

                        <label>Autor</label>

                        <input
                            v-model="form.author"
                            type="text"
                            placeholder="Ej: J.K Rowling"
                        >

                    </div>

                    <div class="input-group">

                        <label>Editorial</label>

                        <input
                            v-model="form.editorial"
                            type="text"
                            placeholder="Ej: Planeta"
                        >

                    </div>

                    <div class="input-group">

                        <label>Edición</label>

                        <input
                            v-model="form.edition"
                            type="text"
                            placeholder="Ej: Primera edición"
                        >

                    </div>

                    <div class="input-group">

                        <label>Fecha de lanzamiento</label>

                        <input
                            v-model="form.release_date"
                            type="date"
                        >

                    </div>

                    <div class="input-group">

                        <label>Categoría</label>

                        <select v-model="form.category_id">

                            <option value="">
                                Seleccionar categoría
                            </option>

                            <option
                                v-for="category in categories"
                                :key="category.id"
                                :value="category.id"
                            >
                                {{ category.name }}
                            </option>

                        </select>

                    </div>

                </div>

                <div class="upload-box">

                    <label>Portada del Libro</label>

                    <input
                        type="file"
                        @change="handleImage"
                    >

                </div>

                <button type="submit" class="save-btn">
                    Guardar Libro
                </button>

            </form>

        </div>

        <!-- CATÁLOGO -->
        <section class="catalog-section">

            <div class="catalog-header">

                <h2>📖 Catálogo de Libros</h2>

                <p>
                    Libros registrados en el sistema
                </p>

            </div>

            <div class="books-grid">

                <div
                    v-for="book in books"
                    :key="book.id"
                    class="book-card"
                >

                    <!-- IMAGEN -->
                    <div class="book-image">

                        <img
                            :src="'/storage/' + book.cover"
                            alt="Portada"
                        >

                    </div>

                    <!-- INFO -->
                    <div class="book-info">

                        <h3 class="book-title">
                            {{ book.name }}
                        </h3>

                        <div class="book-details">

                            <div class="detail-row">
                                <span>✍ Autor</span>
                                <p>{{ book.author }}</p>
                            </div>

                            <div class="detail-row">
                                <span>🏢 Editorial</span>
                                <p>{{ book.editorial }}</p>
                            </div>

                            <div class="detail-row">
                                <span>📘 Edición</span>
                                <p>{{ book.edition }}</p>
                            </div>

                            <div class="detail-row">
                                <span>🏷 Categoría</span>
                                <p>{{ book.category.name }}</p>
                            </div>

                            <div class="detail-row">
                                <span>📅 Lanzamiento</span>
                                <p>{{ book.release_date }}</p>
                            </div>

                        </div>

                        <button
                            class="delete-btn"
                            @click="deleteBook(book.id)"
                        >
                            🗑 Eliminar Libro
                        </button>

                    </div>

                </div>

            </div>

        </section>

    </div>

</div>

</template>

<script>

import axios from 'axios'

export default {

    data() {

        return {

            books: [],
            categories: [],

            form: {
                name: '',
                author: '',
                editorial: '',
                edition: '',
                release_date: '',
                category_id: '',
                cover: null
            }
        }
    },

    mounted() {

        this.getBooks()
        this.getCategories()
    },

    methods: {

        handleImage(event) {

            this.form.cover = event.target.files[0]
        },

        async getBooks() {

            const response = await axios.get('/api/books')

            this.books = response.data
        },

        async getCategories() {

            const response = await axios.get('/api/categories')

            this.categories = response.data
        },

        async saveBook() {

            try {

                const data = new FormData()

                data.append('name', this.form.name)
                data.append('author', this.form.author)
                data.append('editorial', this.form.editorial)
                data.append('edition', this.form.edition)
                data.append('release_date', this.form.release_date)
                data.append('category_id', this.form.category_id)
                data.append('cover', this.form.cover)

                await axios.post('/api/books', data)

                alert('Libro guardado correctamente')

                this.getBooks()

            } catch(error) {

                console.log(error)

                alert('Error al guardar libro')
            }
        },

        async deleteBook(id) {

            if(confirm('¿Deseas eliminar este libro?')) {

                await axios.delete('/api/books/' + id)

                this.getBooks()
            }
        }
    }
}
</script>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background:#eef2ff;
}

.app{
    min-height:100vh;
}

/* NAVBAR */

.navbar{
    width:100%;
    background:#111827;
    color:white;
    padding:22px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.15);
    position:sticky;
    top:0;
    z-index:1000;
}

.logo{
    font-size:32px;
    font-weight:bold;
}

.nav-text{
    color:#d1d5db;
    font-size:18px;
}

/* HERO */

.hero{
    height:350px;
    background:url('https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=1974&auto=format&fit=crop') center/cover;
}

.overlay{
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.65);
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
    color:white;
    padding:20px;
}

.overlay h1{
    font-size:55px;
    margin-bottom:15px;
}

.overlay p{
    font-size:22px;
    color:#d1d5db;
}

/* CONTAINER */

.container{
    width:90%;
    margin:auto;
    padding:50px 0;
}

/* FORMULARIO */

.form-card{
    background:white;
    border-radius:30px;
    padding:40px;
    margin-top:-80px;
    position:relative;
    z-index:10;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.form-header h2{
    font-size:38px;
    color:#111827;
    margin-bottom:10px;
}

.form-header p{
    color:#6b7280;
    margin-bottom:30px;
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
}

.input-group{
    display:flex;
    flex-direction:column;
}

.input-group label{
    margin-bottom:10px;
    font-weight:600;
    color:#374151;
}

.input-group input,
.input-group select{
    padding:16px;
    border-radius:15px;
    border:1px solid #d1d5db;
    font-size:15px;
    transition:0.3s;
    background:#f9fafb;
}

.input-group input:focus,
.input-group select:focus{
    border-color:#6366f1;
    outline:none;
    box-shadow:0 0 10px rgba(99,102,241,0.3);
}

.upload-box{
    margin-top:30px;
}

.upload-box label{
    display:block;
    margin-bottom:10px;
    font-weight:600;
    color:#374151;
}

.upload-box input{
    width:100%;
    padding:18px;
    border:2px dashed #818cf8;
    border-radius:18px;
    background:#eef2ff;
}

.save-btn{
    width:100%;
    margin-top:35px;
    padding:18px;
    border:none;
    border-radius:18px;
    background:linear-gradient(135deg,#6366f1,#8b5cf6);
    color:white;
    font-size:18px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.save-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 20px rgba(99,102,241,0.35);
}

/* CATÁLOGO */

.catalog-section{
    margin-top:70px;
}

.catalog-header{
    margin-bottom:35px;
}

.catalog-header h2{
    font-size:42px;
    color:#111827;
    margin-bottom:10px;
}

.catalog-header p{
    color:#6b7280;
    font-size:18px;
}

/* GRID */

.books-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:35px;
}

/* CARD */

.book-card{
    background:white;
    border-radius:28px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    transition:0.3s;
    display:flex;
    flex-direction:column;
}

.book-card:hover{
    transform:translateY(-8px);
}

/* IMAGEN */

.book-image{
    width:100%;
    height:280px;
    background:#f3f4f6;
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
}

.book-image img{
    width:100%;
    height:100%;
    object-fit:contain;
    padding:15px;
    transition:0.3s;
}

.book-card:hover img{
    transform:scale(1.04);
}

/* INFO */

.book-info{
    padding:25px;
    display:flex;
    flex-direction:column;
    flex:1;
}

.book-title{
    font-size:28px;
    color:#111827;
    margin-bottom:20px;
    line-height:1.3;
    min-height:70px;
}

/* DETALLES */

.book-details{
    display:flex;
    flex-direction:column;
    gap:15px;
}

.detail-row{
    background:#f9fafb;
    padding:14px 16px;
    border-radius:16px;
    border:1px solid #ececec;
}

.detail-row span{
    display:block;
    color:#4f46e5;
    font-weight:bold;
    margin-bottom:5px;
    font-size:14px;
}

.detail-row p{
    color:#374151;
    font-size:15px;
    word-break:break-word;
}

/* BOTÓN */

.delete-btn{
    width:100%;
    margin-top:25px;
    padding:15px;
    border:none;
    border-radius:15px;
    background:linear-gradient(135deg,#ef4444,#dc2626);
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.delete-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 15px rgba(239,68,68,0.3);
}

/* RESPONSIVE */

@media(max-width:768px){

    .overlay h1{
        font-size:38px;
    }

    .overlay p{
        font-size:18px;
    }

    .navbar{
        flex-direction:column;
        gap:10px;
    }

    .form-card{
        padding:25px;
        margin-top:-50px;
    }

    .catalog-header h2{
        font-size:34px;
    }

    .book-title{
        font-size:24px;
    }

}

</style>