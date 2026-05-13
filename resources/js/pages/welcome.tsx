import { Head, Link, usePage } from '@inertiajs/react';
import { motion, useScroll, useTransform } from 'framer-motion';
import { dashboard, login, register } from '@/routes';
import { useState, useEffect } from 'react';

export default function Welcome({
    canRegister = true,
}: {
    canRegister?: boolean;
}) {
    const { auth } = usePage().props;
    const { scrollY } = useScroll();
    const [isScrolled, setIsScrolled] = useState(false);
    const [projects, setProjects] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        const updateScrolled = () => setIsScrolled(window.scrollY > 50);
        window.addEventListener('scroll', updateScrolled);
        return () => window.removeEventListener('scroll', updateScrolled);
    }, []);

    useEffect(() => {
        fetchProjects();
    }, []);

    const fetchProjects = async () => {
        try {
            const response = await fetch('/api/v1/web/projects');
            const data = await response.json();
            setProjects(data.data.slice(0, 6)); // Mostrar máximo 6 proyectos
        } catch (error) {
            console.error('Error fetching projects:', error);
        } finally {
            setLoading(false);
        }
    };

    const fadeInUp = {
        initial: { opacity: 0, y: 60 },
        animate: { opacity: 1, y: 0 },
        transition: { duration: 0.6 }
    };

    const staggerContainer = {
        animate: {
            transition: {
                staggerChildren: 0.1
            }
        }
    };

    return (
        <>
            <Head title="TerraInvest - Invierte en Tu Futuro" />
            <div className="min-h-screen bg-white">
                {/* Navbar */}
                <motion.nav
                    className={`fixed top-0 w-full z-50 transition-all duration-300 ${
                        isScrolled
                            ? 'bg-slate-900/95 backdrop-blur-md shadow-lg'
                            : 'bg-transparent'
                    }`}
                    initial={{ y: -100 }}
                    animate={{ y: 0 }}
                    transition={{ duration: 0.5 }}
                >
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="flex justify-between items-center py-4">
                            <motion.div
                                className="flex items-center"
                                whileHover={{ scale: 1.05 }}
                                transition={{ type: "spring", stiffness: 400 }}
                            >
                                <h1 className="text-2xl font-bold text-amber-400">TerraInvest</h1>
                            </motion.div>

                            <div className="hidden md:flex items-center space-x-8">
                                <a href="#inicio" className={`transition-colors ${isScrolled ? 'text-white hover:text-amber-400' : 'text-slate-700 hover:text-amber-400'}`}>Inicio</a>
                                <a href="#proyectos" className={`transition-colors ${isScrolled ? 'text-white hover:text-amber-400' : 'text-slate-700 hover:text-amber-400'}`}>Proyectos</a>
                                <a href="#nosotros" className={`transition-colors ${isScrolled ? 'text-white hover:text-amber-400' : 'text-slate-700 hover:text-amber-400'}`}>Nosotros</a>
                                <a href="#testimonios" className={`transition-colors ${isScrolled ? 'text-white hover:text-amber-400' : 'text-slate-700 hover:text-amber-400'}`}>Testimonios</a>
                                <a href="#contacto" className={`transition-colors ${isScrolled ? 'text-white hover:text-amber-400' : 'text-slate-700 hover:text-amber-400'}`}>Contacto</a>
                            </div>

                            <div className="flex items-center space-x-4">
                                {auth.user ? (
                                    <Link
                                        href={dashboard()}
                                        className="bg-amber-400 text-slate-900 px-6 py-2 rounded-full font-semibold hover:bg-amber-300 transition-colors shadow-lg"
                                    >
                                        Dashboard
                                    </Link>
                                ) : (
                                    <>
                                        <Link
                                            href={login()}
                                            className={`transition-colors ${isScrolled ? 'text-white hover:text-amber-400' : 'text-slate-700 hover:text-amber-400'}`}
                                        >
                                            Iniciar Sesión
                                        </Link>
                                        {canRegister && (
                                            <motion.button
                                                className="bg-amber-400 text-slate-900 px-6 py-2 rounded-full font-semibold hover:bg-amber-300 transition-colors shadow-lg"
                                                whileHover={{ scale: 1.05 }}
                                                whileTap={{ scale: 0.95 }}
                                            >
                                                Cotizar Ahora
                                            </motion.button>
                                        )}
                                    </>
                                )}
                            </div>
                        </div>
                    </div>
                </motion.nav>

                {/* Hero Section */}
                <section id="inicio" className="relative min-h-screen flex items-center justify-center overflow-hidden">
                    {/* Background Image */}
                    <div className="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
                        <div className="absolute inset-0 opacity-20" style={{
                            backgroundImage: `radial-gradient(circle at 25% 25%, rgba(212, 175, 55, 0.1) 0%, transparent 50%),
                                             radial-gradient(circle at 75% 75%, rgba(212, 175, 55, 0.05) 0%, transparent 50%)`,
                            backgroundSize: '60px 60px'
                        }}></div>
                        <div className="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent"></div>
                    </div>

                    <div className="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                        <motion.div
                            initial={{ opacity: 0, y: 50 }}
                            animate={{ opacity: 1, y: 0 }}
                            transition={{ duration: 0.8, delay: 0.2 }}
                        >
                            <motion.h1
                                className="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight"
                                initial={{ opacity: 0, y: 30 }}
                                animate={{ opacity: 1, y: 0 }}
                                transition={{ duration: 0.8, delay: 0.4 }}
                            >
                                Invierte Hoy en
                                <span className="block text-amber-400">Tu Futuro</span>
                            </motion.h1>

                            <motion.p
                                className="text-xl md:text-2xl text-slate-300 mb-12 max-w-3xl mx-auto leading-relaxed"
                                initial={{ opacity: 0, y: 30 }}
                                animate={{ opacity: 1, y: 0 }}
                                transition={{ duration: 0.8, delay: 0.6 }}
                            >
                                Compra lotes y terrenos con alta valorización en las mejores zonas.
                                <span className="text-amber-400 font-semibold">¡Oportunidad limitada!</span>
                            </motion.p>

                            <motion.div
                                className="flex flex-col sm:flex-row gap-6 justify-center"
                                initial={{ opacity: 0, y: 30 }}
                                animate={{ opacity: 1, y: 0 }}
                                transition={{ duration: 0.8, delay: 0.8 }}
                            >
                                <motion.button
                                    className="bg-amber-400 text-slate-900 px-8 py-4 rounded-full font-bold text-lg hover:bg-amber-300 transition-colors shadow-2xl"
                                    whileHover={{ scale: 1.05, boxShadow: "0 20px 40px rgba(212, 175, 55, 0.3)" }}
                                    whileTap={{ scale: 0.95 }}
                                >
                                    Ver Proyectos
                                </motion.button>
                                <motion.button
                                    className="border-2 border-white text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-white hover:text-slate-900 transition-all shadow-xl"
                                    whileHover={{ scale: 1.05 }}
                                    whileTap={{ scale: 0.95 }}
                                >
                                    Agenda una Visita
                                </motion.button>
                            </motion.div>
                        </motion.div>
                    </div>

                    {/* Scroll Indicator */}
                    <motion.div
                        className="absolute bottom-8 left-1/2 transform -translate-x-1/2"
                        animate={{ y: [0, 10, 0] }}
                        transition={{ duration: 2, repeat: Infinity }}
                    >
                        <div className="w-6 h-10 border-2 border-white rounded-full flex justify-center">
                            <div className="w-1 h-3 bg-white rounded-full mt-2 animate-pulse"></div>
                        </div>
                    </motion.div>
                </section>

                {/* Beneficios Section */}
                <section className="py-20 bg-slate-50">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <motion.div
                            className="text-center mb-16"
                            {...fadeInUp}
                        >
                            <h2 className="text-4xl font-bold text-slate-900 mb-4">
                                ¿Por qué invertir con nosotros?
                            </h2>
                            <p className="text-xl text-slate-600 max-w-2xl mx-auto">
                                Descubre las ventajas que hacen de TerraInvest tu mejor opción para invertir en bienes raíces
                            </p>
                        </motion.div>

                        <motion.div
                            className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8"
                            variants={staggerContainer}
                            initial="initial"
                            whileInView="animate"
                            viewport={{ once: true }}
                        >
                            {[
                                {
                                    icon: "📈",
                                    title: "Alta Valorización",
                                    description: "Terrenos en zonas de crecimiento garantizado con retornos superiores al 25% anual"
                                },
                                {
                                    icon: "🛡️",
                                    title: "Documentación Segura",
                                    description: "Todos nuestros proyectos cuentan con títulos de propiedad claros y verificados"
                                },
                                {
                                    icon: "📍",
                                    title: "Ubicaciones Estratégicas",
                                    description: "Proyectos ubicados en áreas con alto potencial de desarrollo urbano"
                                },
                                {
                                    icon: "💰",
                                    title: "Financiamiento Accesible",
                                    description: "Planes de pago flexibles y opciones de financiamiento bancario"
                                }
                            ].map((benefit, index) => (
                                <motion.div
                                    key={index}
                                    className="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300"
                                    variants={fadeInUp}
                                    whileHover={{ y: -5 }}
                                >
                                    <div className="text-4xl mb-4">{benefit.icon}</div>
                                    <h3 className="text-xl font-bold text-slate-900 mb-3">{benefit.title}</h3>
                                    <p className="text-slate-600">{benefit.description}</p>
                                </motion.div>
                            ))}
                        </motion.div>
                    </div>
                </section>

                {/* Proyectos Destacados */}
                <section id="proyectos" className="py-20 bg-white">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <motion.div
                            className="text-center mb-16"
                            {...fadeInUp}
                        >
                            <h2 className="text-4xl font-bold text-slate-900 mb-4">
                                Proyectos Destacados
                            </h2>
                            <p className="text-xl text-slate-600 max-w-2xl mx-auto">
                                Descubre nuestras mejores oportunidades de inversión inmobiliaria
                            </p>
                        </motion.div>

                        <motion.div
                            className="grid grid-cols-1 md:grid-cols-3 gap-8"
                            variants={staggerContainer}
                            initial="initial"
                            whileInView="animate"
                            viewport={{ once: true }}
                        >
                            {loading ? (
                                // Loading state
                                Array.from({ length: 3 }).map((_, index) => (
                                    <motion.div
                                        key={index}
                                        className="bg-slate-50 rounded-2xl overflow-hidden shadow-lg animate-pulse"
                                        variants={fadeInUp}
                                    >
                                        <div className="h-48 bg-slate-200"></div>
                                        <div className="p-6">
                                            <div className="h-6 bg-slate-200 rounded mb-2"></div>
                                            <div className="h-4 bg-slate-200 rounded mb-4"></div>
                                            <div className="flex justify-between items-center">
                                                <div className="h-6 bg-slate-200 rounded w-24"></div>
                                                <div className="h-8 bg-slate-200 rounded-full w-24"></div>
                                            </div>
                                        </div>
                                    </motion.div>
                                ))
                            ) : projects.length > 0 ? (
                                projects.map((project, index) => (
                                    <motion.div
                                        key={project.id}
                                        className="bg-slate-50 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300"
                                        variants={fadeInUp}
                                        whileHover={{ y: -10 }}
                                    >
                                        <div className="h-48 bg-slate-200 overflow-hidden">
                                            {project.images && project.images.length > 0 ? (
                                                <img
                                                    src={project.images[0].url}
                                                    alt={project.name}
                                                    className="w-full h-full object-cover"
                                                    onError={(e) => {
                                                        e.target.style.display = 'none';
                                                        e.target.nextSibling.style.display = 'flex';
                                                    }}
                                                />
                                            ) : null}
                                            <div className="w-full h-full flex items-center justify-center text-6xl bg-gradient-to-br from-slate-200 to-slate-300"
                                                 style={{ display: project.images && project.images.length > 0 ? 'none' : 'flex' }}>
                                                🏠
                                            </div>
                                        </div>
                                        <div className="p-6">
                                            <h3 className="text-2xl font-bold text-slate-900 mb-2">{project.name}</h3>
                                            <p className="text-slate-600 mb-4">{project.location}</p>
                                            <div className="flex justify-between items-center">
                                                <div>
                                                    <span className="text-sm text-slate-500">{project.free_lots_count} lotes disponibles</span>
                                                    <div className="text-lg font-bold text-amber-400">
                                                        {project.project_type?.name}
                                                    </div>
                                                </div>
                                                <a
                                                    href={`/proyecto/${project.id}`}
                                                    className="bg-slate-900 text-white px-6 py-2 rounded-full font-semibold hover:bg-slate-800 transition-colors inline-flex items-center justify-center"
                                                >
                                                    Ver Detalles
                                                </a>
                                            </div>
                                        </div>
                                    </motion.div>
                                ))
                            ) : (
                                // No projects state
                                <div className="col-span-3 text-center py-12">
                                    <p className="text-slate-500 text-lg">No hay proyectos disponibles en este momento.</p>
                                </div>
                            )}
                        </motion.div>
                    </div>
                </section>

                {/* ¿Por qué elegirnos? */}
                <section id="nosotros" className="py-20 bg-slate-900 text-white">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                            <motion.div
                                initial={{ opacity: 0, x: -50 }}
                                whileInView={{ opacity: 1, x: 0 }}
                                transition={{ duration: 0.8 }}
                                viewport={{ once: true }}
                            >
                                <div className="h-96 bg-gradient-to-br from-slate-700 to-slate-800 rounded-2xl flex items-center justify-center text-8xl">
                                    👥
                                </div>
                            </motion.div>

                            <motion.div
                                initial={{ opacity: 0, x: 50 }}
                                whileInView={{ opacity: 1, x: 0 }}
                                transition={{ duration: 0.8 }}
                                viewport={{ once: true }}
                            >
                                <h2 className="text-4xl font-bold mb-8">
                                    ¿Por qué elegir <span className="text-amber-400">TerraInvest</span>?
                                </h2>

                                <div className="space-y-6">
                                    <div className="flex items-start space-x-4">
                                        <div className="w-12 h-12 bg-amber-400 rounded-full flex items-center justify-center text-slate-900 font-bold text-xl">
                                            ✓
                                        </div>
                                        <div>
                                            <h3 className="text-xl font-semibold mb-2">Más de 500 clientes satisfechos</h3>
                                            <p className="text-slate-300">Confían en nosotros para hacer crecer su patrimonio</p>
                                        </div>
                                    </div>

                                    <div className="flex items-start space-x-4">
                                        <div className="w-12 h-12 bg-amber-400 rounded-full flex items-center justify-center text-slate-900 font-bold text-xl">
                                            ✓
                                        </div>
                                        <div>
                                            <h3 className="text-xl font-semibold mb-2">Asesoría personalizada</h3>
                                            <p className="text-slate-300">Te acompañamos en cada paso de tu inversión</p>
                                        </div>
                                    </div>

                                    <div className="flex items-start space-x-4">
                                        <div className="w-12 h-12 bg-amber-400 rounded-full flex items-center justify-center text-slate-900 font-bold text-xl">
                                            ✓
                                        </div>
                                        <div>
                                            <h3 className="text-xl font-semibold mb-2">Proceso seguro y transparente</h3>
                                            <p className="text-slate-300">Documentación clara y procesos legales garantizados</p>
                                        </div>
                                    </div>

                                    <div className="flex items-start space-x-4">
                                        <div className="w-12 h-12 bg-amber-400 rounded-full flex items-center justify-center text-slate-900 font-bold text-xl">
                                            ✓
                                        </div>
                                        <div>
                                            <h3 className="text-xl font-semibold mb-2">Experiencia en inversiones inmobiliarias</h3>
                                            <p className="text-slate-300">Más de 10 años en el mercado inmobiliario</p>
                                        </div>
                                    </div>
                                </div>
                            </motion.div>
                        </div>
                    </div>
                </section>

                {/* Testimonios */}
                <section id="testimonios" className="py-20 bg-slate-50">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <motion.div
                            className="text-center mb-16"
                            {...fadeInUp}
                        >
                            <h2 className="text-4xl font-bold text-slate-900 mb-4">
                                Lo que dicen nuestros clientes
                            </h2>
                            <p className="text-xl text-slate-600 max-w-2xl mx-auto">
                                Historias reales de éxito de inversionistas que confiaron en nosotros
                            </p>
                        </motion.div>

                        <motion.div
                            className="grid grid-cols-1 md:grid-cols-3 gap-8"
                            variants={staggerContainer}
                            initial="initial"
                            whileInView="animate"
                            viewport={{ once: true }}
                        >
                            {[
                                {
                                    name: "María González",
                                    role: "Inversionista Privada",
                                    content: "Invertí en Valle del Sol hace 2 años y mi terreno se ha valorizado un 35%. ¡Excelente decisión!",
                                    rating: 5
                                },
                                {
                                    name: "Carlos Rodríguez",
                                    role: "Empresario",
                                    content: "El proceso fue transparente y profesional. Mi familia ya vive en uno de sus proyectos.",
                                    rating: 5
                                },
                                {
                                    name: "Ana López",
                                    role: "Arquitecta",
                                    content: "Como profesional del sector, aprecio la calidad de sus terrenos y ubicaciones estratégicas.",
                                    rating: 5
                                }
                            ].map((testimonial, index) => (
                                <motion.div
                                    key={index}
                                    className="bg-white p-8 rounded-2xl shadow-lg"
                                    variants={fadeInUp}
                                    whileHover={{ y: -5 }}
                                >
                                    <div className="flex mb-4">
                                        {[...Array(testimonial.rating)].map((_, i) => (
                                            <span key={i} className="text-amber-400 text-xl">★</span>
                                        ))}
                                    </div>
                                    <p className="text-slate-600 mb-6 italic">"{testimonial.content}"</p>
                                    <div>
                                        <h4 className="font-bold text-slate-900">{testimonial.name}</h4>
                                        <p className="text-slate-500 text-sm">{testimonial.role}</p>
                                    </div>
                                </motion.div>
                            ))}
                        </motion.div>
                    </div>
                </section>

                {/* CTA Final */}
                <section className="py-20 bg-slate-900 text-white relative overflow-hidden">
                    <div className="absolute inset-0 bg-gradient-to-r from-amber-400/10 to-transparent"></div>
                    <div className="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                        <motion.div
                            initial={{ opacity: 0, scale: 0.9 }}
                            whileInView={{ opacity: 1, scale: 1 }}
                            transition={{ duration: 0.8 }}
                            viewport={{ once: true }}
                        >
                            <h2 className="text-4xl md:text-5xl font-bold mb-6">
                                Haz crecer tu dinero invirtiendo en
                                <span className="block text-amber-400">bienes raíces</span>
                            </h2>
                            <p className="text-xl text-slate-300 mb-12 max-w-2xl mx-auto">
                                No esperes más. Las mejores oportunidades se van rápido.
                                <span className="text-amber-400 font-semibold">¡Contacta hoy mismo!</span>
                            </p>

                            <div className="flex flex-col sm:flex-row gap-6 justify-center">
                                <motion.button
                                    className="bg-green-500 text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-green-400 transition-colors shadow-2xl flex items-center justify-center space-x-2"
                                    whileHover={{ scale: 1.05, boxShadow: "0 20px 40px rgba(34, 197, 94, 0.3)" }}
                                    whileTap={{ scale: 0.95 }}
                                >
                                    <span>💬</span>
                                    <span>Hablar por WhatsApp</span>
                                </motion.button>
                                <motion.button
                                    className="bg-amber-400 text-slate-900 px-8 py-4 rounded-full font-bold text-lg hover:bg-amber-300 transition-colors shadow-2xl"
                                    whileHover={{ scale: 1.05, boxShadow: "0 20px 40px rgba(212, 175, 55, 0.3)" }}
                                    whileTap={{ scale: 0.95 }}
                                >
                                    Solicitar Información
                                </motion.button>
                            </div>
                        </motion.div>
                    </div>
                </section>

                {/* Footer */}
                <footer id="contacto" className="bg-slate-900 text-white py-16">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="grid grid-cols-1 md:grid-cols-4 gap-8">
                            <div className="col-span-1 md:col-span-2">
                                <h3 className="text-2xl font-bold text-amber-400 mb-4">TerraInvest</h3>
                                <p className="text-slate-300 mb-6 max-w-md">
                                    Tu socio confiable para invertir en bienes raíces. Creamos oportunidades de crecimiento patrimonial con proyectos de alta calidad.
                                </p>
                                <div className="flex space-x-4">
                                    <a href="#" className="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-amber-400 hover:text-slate-900 transition-colors">
                                        <span className="text-sm">📘</span>
                                    </a>
                                    <a href="#" className="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-amber-400 hover:text-slate-900 transition-colors">
                                        <span className="text-sm">🐦</span>
                                    </a>
                                    <a href="#" className="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-amber-400 hover:text-slate-900 transition-colors">
                                        <span className="text-sm">📷</span>
                                    </a>
                                    <a href="#" className="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-amber-400 hover:text-slate-900 transition-colors">
                                        <span className="text-sm">💼</span>
                                    </a>
                                </div>
                            </div>

                            <div>
                                <h4 className="font-bold text-lg mb-4">Enlaces Rápidos</h4>
                                <ul className="space-y-2">
                                    <li><a href="#inicio" className="text-slate-300 hover:text-amber-400 transition-colors">Inicio</a></li>
                                    <li><a href="#proyectos" className="text-slate-300 hover:text-amber-400 transition-colors">Proyectos</a></li>
                                    <li><a href="#nosotros" className="text-slate-300 hover:text-amber-400 transition-colors">Nosotros</a></li>
                                    <li><a href="#testimonios" className="text-slate-300 hover:text-amber-400 transition-colors">Testimonios</a></li>
                                    <li><a href="#contacto" className="text-slate-300 hover:text-amber-400 transition-colors">Contacto</a></li>
                                </ul>
                            </div>

                            <div>
                                <h4 className="font-bold text-lg mb-4">Contacto</h4>
                                <div className="space-y-3">
                                    <div className="flex items-center space-x-3">
                                        <span className="text-amber-400">📍</span>
                                        <span className="text-slate-300">Av. Reforma 123, CDMX</span>
                                    </div>
                                    <div className="flex items-center space-x-3">
                                        <span className="text-amber-400">📞</span>
                                        <span className="text-slate-300">+52 55 1234 5678</span>
                                    </div>
                                    <div className="flex items-center space-x-3">
                                        <span className="text-amber-400">✉️</span>
                                        <span className="text-slate-300">info@terainvest.com</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div className="border-t border-slate-800 mt-12 pt-8 text-center">
                            <p className="text-slate-400">
                                © 2024 TerraInvest. Todos los derechos reservados. |
                                <span className="text-amber-400"> Invirtiendo en tu futuro</span>
                            </p>
                        </div>
                    </div>
                </footer>
            </div>
        </>
    );
}
