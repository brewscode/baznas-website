/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                hijaubaznas: "#05833F",
                kuningbaznas1: "#FFDB5B",
                kuningbaznas2: "#e0b516",
                hitambaznas: "#221F1F",
                creambaznas: "#FFFDEA",
                bgcerdas: "#D2FFE7",
                bgtuacerdas: "#A7FECF",
                bgtaqwa: "#FFFBEB",
                bgtuataqwa: "#FFF8DA",
                bordertaqwa: "#D0A200",
                bgmakmur: "#EBF7FF",
                bgtuamakmur: "#D9F0FF",
                bordermakmur: "#326BFF",
                bgpeduli: "#FFE3CA",
                bgtuapeduli: "#FFDBBB",
                borderpeduli: "#FF5C00",
                bgsehat: "#FFDBE8",
                bgtuasehat: "#FFCDDF",
                bordersehat: "#FF007A",
            },
            backgroundImage: {
                "baznas-hero": "url('../../public/assets/img/home-hero.jpg')",
                "baznas-pattern-islamic": "url('../../public/assets/img/pattern/pattern-islamic.svg')",
                "baznas-pattern-wave": "url('../../public/assets/img/pattern/pattern-wave.svg')",
            },
        },
    },
    plugins: [],
};
