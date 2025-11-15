
import path from 'path';
export default {
  plugins: [
    
  ],
  base: '/themes/custom/super_info/dist/',
  assetsInclude: ['/static/images/*'],
  build: {
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      // overwrite default .html entry
      input: {
        main: '/static/js/main.js',
        
      },
      // Remove the [hash] since Drupal will take care of that.
      output: {
        assetFileNames: ({name}) => {
          console.log(name);
          if (/\.(gif|jpe?g|png|svg)$/.test(name ?? '')){
              return 'images/[name]-[hash].[ext]';
          }

          if (/\.(ttf)$/.test(name ?? '')){
            return 'fonts/[name].[ext]';
        }
          return '[name].[ext]';
        },
        entryFileNames: `[name].js`,
        chunkFileNames: `chunks/[name].[hash].js`,
        // assetFileNames: `[name].[ext]`
      }
    }
  },

  resolve: {
    alias: {
      'jquery': '/js/jquery.module.js',
      
    },
  },
}
