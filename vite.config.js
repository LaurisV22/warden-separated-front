import vituum from 'vituum';
import handlebars from '@vituum/vite-plugin-handlebars';
import layouts from 'handlebars-layouts';
import Handlebars from 'handlebars';

export default {
    plugins: [
        vituum({
            input: [
                './src/css/*.{css,pcss,scss,sass,less,styl,stylus}',
                './src/js/*.{js,ts,mjs}'
            ],
        }),
        handlebars({
            root: './src',
            helpers: {
                ...layouts(Handlebars),
            },
            partials: {
                directory: null,
                extname: false
            },
        }),
    ]
};
