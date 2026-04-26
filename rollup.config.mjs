import resolve from '@rollup/plugin-node-resolve';
import commonjs from '@rollup/plugin-commonjs';
import babel from '@rollup/plugin-babel';
import postcss from 'rollup-plugin-postcss';
import replace from '@rollup/plugin-replace';

export default {
    input: 'client/admin/src/main.js',
    output: {
        file: 'client/admin/dist/markdown-admin.js',
        format: 'iife',
        name: 'SilverstripeMarkdown',
    },
    plugins: [
        replace({
            preventAssignment: true,
            'process.env.NODE_ENV': JSON.stringify('production'),
        }),
        resolve({
            extensions: ['.js', '.jsx'],
            browser: true,
            preferBuiltins: false,
        }),
        commonjs(),
        babel({
            babelHelpers: 'bundled',
            presets: [
                '@babel/preset-env',
                '@babel/preset-react',
            ],
            extensions: ['.js', '.jsx'],
            exclude: 'node_modules/**',
        }),
        postcss({
            extract: 'markdown-admin.css',
            minimize: true,
        }),
    ],
};

