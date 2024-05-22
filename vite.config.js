import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import ckeditor5 from '@ckeditor/vite-plugin-ckeditor5';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/sass/main.scss',
                'resources/sass/main_query.scss',
                'resources/sass/main_index.scss',
                'resources/sass/main_assist.scss',
                'resources/js/app.js',
                'resources/js/inscriptions/main.js',
                'resources/js/queries/main_query.js',
                'resources/js/reports/main_index.js',
                'resources/js/assists/main_assist.js',
            ],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        ckeditor5({ 
            theme: require.resolve('@ckeditor/ckeditor5-theme-lark')
        })
    ],
    define: {
        __VUE_PROD_HYDRATION_MISMATCH_DETAILS__: false,
    },
    build: {
        sourcemap: false,
    },
    resolve: {
        alias: {
            vue: 'vue/dist/vue.esm-bundler.js',
        },
    },
    optimizeDeps: {
        include: ['@ckeditor/ckeditor5-vue'],
        esbuildOptions: {
          define: {
            global: 'window'
          }
        }
    }
});
