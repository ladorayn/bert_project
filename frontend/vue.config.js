const { defineConfig } = require('@vue/cli-service')

module.exports = defineConfig({
  transpileDependencies: true
})


module.exports = {
  chainWebpack: config => {
    config.module.rules.delete('eslint');
  },  

}

// module.exports = {
//   transpileDependencies: true,
//   chainWebpack: config => {
//     // Menghapus aturan eslint
//     config.module.rules.delete('eslint');
//   }
// }
