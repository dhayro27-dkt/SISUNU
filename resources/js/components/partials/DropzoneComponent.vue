<template>
    <div>
        <div v-bind="getRootProps()" class="dropzone">
            <div class="borde-dropzone d-flex justify-content-center align-items-center">
                <div>
                    <input v-bind="getInputProps()" />
                    <!-- <p v-if="isDragActive">Suelta los archivos aqui!</p> -->
                    <span v-if="files.length > 0">{{ files.length }} archivos fueron subidos.</span>
                    <span v-else>Arrastre y suelte algunos archivos aquí, o haga clic para seleccionar archivos</span>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import { ref, onMounted } from "vue";
    import { useDropzone } from "vue3-dropzone";

    export default {
        name: "DropzoneComponent",
        props: {
            url: String
        },
        setup(props) {

            const files = ref([]);

            const saveFiles = (files) => {
                // const formData = new FormData();
                // console.log(files);
                // for (let x = 0; x < files.length; x++) {
                //     formData.append("images[]", files[x]);
                // }
                // console.log(formData.length);

                axios.post(props.url, {images: files}, {headers: {"Content-Type": "multipart/form-data"}})
                .then((response) => {
                    console.info(response.data);
                })
                .catch((err) => {
                    console.error(err);
                });
            };

            function onDrop(acceptFiles, rejectReasons) {
                saveFiles(acceptFiles); // saveFiles as callback
                files.value = acceptFiles;
                console.log(rejectReasons);
            }

            const { getRootProps, getInputProps, ...rest } = useDropzone({ onDrop });

            return {
                getRootProps,
                getInputProps,
                ...rest,
                files,
            };
        },
    };
</script>

<style lang="scss" scoped>
    .dropzone {
        width: 100%;
        margin: 0 auto;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 12px;
    }

    .borde-dropzone {
        border: 1px dashed #ccc;
        border-radius: 8px;
        transition: all 0.3s ease;
        background: #fff;
        cursor: pointer;

        height: 100px;

        &.isDragActive {
            border: 2px dashed #ffb300;
            background: rgb(255 167 18 / 20%);
        }
    }

</style>
