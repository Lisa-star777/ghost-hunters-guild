<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация Ghostbusters</title>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <style>
        .guild-form {
            max-width: 600px;
            margin: 2rem auto;
            background: #d6d6d6ff;
            padding: 2rem;
            border-radius: 15px;
            border: 2px solid #000000ff;
            font-family: 'Segoe UI', Tahoma,Verdana, sans-serif;
        }

        h2 {
            color: #000000ff;
            text-align: center;
            margin-bottom: 2rem;
        }

        .field {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #000000ff;
        }

        input, select, textarea, fieldset {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #000000ff;
            border-radius: 8px;
            font-size: 1rem;
        }

        fieldset {
            background: white;
        }

        .is-valid {
            border-color: #48bb78;
            box-shadow: 0 0 5px #48bb78;
        }

        .is-invalid {
            border-color: #f56565;
            box-shadow: 0 0 5px #f56565;
        }

        .error {
            color: #e53e3e;
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }

        button {
            background: #000000ff;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.1rem;
            width: 100%;
            margin-top: 1rem;
        }

        button:hover {
            background: #000000ff;
        }

        .checkbox-group {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .checkbox-group label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: normal;
        }

        .debug {
            margin-top: 2rem;
            padding: 1rem;
            background: #000000ff;
            color: #ffffffff;
            border-radius: 8px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div id="app">
        <form method="POST" action="{{ route('guild.register') }}" @submit="onSubmit" class="guild-form">
            @csrf
            
            <h2> ВСТУПЛЕНИЕ В РЯДЫ ОХОТНИКОВ ЗА ПРИВИДЕНИЯМИ</h2>

            <!-- Имя -->
            <div class="field">
                <label>Имя охотника</label>
                <input
                    type="text"
                    name="name"
                    v-model="form.name"
                    @blur="onBlur('name')"
                    :class="inputClass('name')"
                    placeholder="Дима Маслеников"
                    value="{{ old('name') }}"
                />
                <p v-if="touched.name && errors.name" class="error"> @{{ errors.name }}</p>
                @error('name')
                    <p class="error"> {{ $message }}</p>
                @enderror
            </div>

            <!-- почта -->
            <div class="field">
                <label>Охотническая почта </label>
                <input
                    type="email"
                    name="email"
                    v-model="form.email"
                    @blur="onBlur('email')"
                    :class="inputClass('email')"
                    placeholder="Lisa@mail.com"
                    value="{{ old('email') }}"
                />
                <p v-if="touched.email && errors.email" class="error"> @{{ errors.email }}</p>
                @error('email')
                    <p class="error"> {{ $message }}</p>
                @enderror
            </div>

            <!-- Возраст -->
            <div class="field">
                <label>Возраст:</label>
                <input
                    type="number"
                    name="age"
                    v-model.number="form.age"
                    @blur="onBlur('age')"
                    :class="inputClass('age')"
                    placeholder="18"
                    value="{{ old('age') }}"
                />
                
                <p v-if="touched.age && errors.age" class="error"> @{{ errors.age }}</p>
                @error('age')
                    <p class="error"> {{ $message }}</p>
                @enderror
            </div>

            <!-- Класс  -->
            <div class="field">
                <label>Класс охотника</label>
                <select name="role" v-model="form.role" @blur="onBlur('role')" :class="inputClass('role')">
                    <option value="">Выбери свой класс:</option>
                    <option value="analyst" {{ old('role') == 'analyst' ? 'selected' : '' }}>Призрачный Аналитик</option>
                    <option value="Defender" {{ old('role') == 'Defender' ? 'selected' : '' }}>Духовный Защитник</option>
                    <option value="Hunter" {{ old('role') == 'Hunter' ? 'selected' : '' }}>Фантомный Ловец</option>
                    <option value="Tactician" {{ old('role') == 'Tactician' ? 'selected' : '' }}> Призрачный Тактик</option>
                </select>
                <p v-if="touched.role && errors.role" class="error"> @{{ errors.role }}</p>
                @error('role')
                    <p class="error"> {{ $message }}</p>
                @enderror
            </div>

            <!-- знания -->
            <div class="field">
                <fieldset @blur.capture="onBlur('interests')" :class="inputClass('interests')">
                    <legend>Знания (выбери 1 или более) </legend>
                    <div class="checkbox-group">
                        <label>
                            <input type="checkbox" name="interests[]" value="Specialist" 
                                v-model="form.interests"
                                {{ is_array(old('interests')) && in_array('Specialist', old('interests')) ? 'checked' : '' }}
                            />Специалист по поимке и содержанию призраков
                        </label>
                        <label>
                            <input type="checkbox" name="interests[]" value="Master" 
                                v-model="form.interests"
                                {{ is_array(old('interests')) && in_array('Master', old('interests')) ? 'checked' : '' }}
                            /> Мастер выслеживания даже самых незаметных духов
                        </label>
                        <label>
                            <input type="checkbox" name="interests[]" value="Strategist" 
                                v-model="form.interests"
                                {{ is_array(old('interests')) && in_array('Strategist', old('interests')) ? 'checked' : '' }}
                            /> Стратег, разрабатывающий планы по нейтрализации угроз
                        </label>
                    </div>
                </fieldset>
                <p v-if="touched.interests && errors.interests" class="error"> @{{ errors.interests }}</p>
                @error('interests')
                    <p class="error"> {{ $message }}</p>
                @enderror
            </div>

            <!-- пароль -->
            <div class="field">
                <label>Пароль </label>
                <input
                    type="password"
                    name="password"
                    v-model.lazy="form.password"
                    @blur="onBlur('password')"
                    :class="inputClass('password')"
                    placeholder="Не менее 8 чисел"
                />
                <p v-if="touched.password && errors.password" class="error"> @{{ errors.password }}</p>
                @error('password')
                    <p class="error"> {{ $message }}</p>
                @enderror
            </div>

            <!-- Подтверждение пароля -->
            <div class="field">
                <label>Подтверждение пароля </label>
                <input
                    type="password"
                    name="password_confirmation"
                    v-model.lazy="form.password2"
                    @blur="onBlur('password2')"
                    :class="inputClass('password2')"
                    placeholder="Повтори пароль"
                />
                <p v-if="touched.password2 && errors.password2" class="error"> @{{ errors.password2 }}</p>
                @error('password_confirmation')
                    <p class="error"> {{ $message }}</p>
                @enderror
            </div>

            <!-- Комментарий -->
            <div class="field">
                <label>Расскажи о себе больше</label>
                <textarea
                    name="comment"
                    v-model.trim="form.comment"
                    @blur="onBlur('comment')"
                    :class="inputClass('comment')"
                    rows="3"
                    placeholder="Расскажи о своих подвигах..."
                >{{ old('comment') }}</textarea>
            </div>

            <!-- Согласие с правилами -->
            <div class="field">
                <label class="checkbox-group">
                    <input type="checkbox" name="agree" v-model="form.agree" @blur="onBlur('agree')"
                        {{ old('agree') ? 'checked' : '' }}
                    />
                    Я принимаю охотников за привидениями
                </label>
                <p v-if="touched.agree && errors.agree" class="error"> @{{ errors.agree }}</p>
                @error('agree')
                    <p class="error"> {{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Вступить в ряды охотников</button>

            <!-- Отладочная информация -->
            <div class="debug" v-if="debugMode">
                <h3>Отладка:</h3>
                <pre>@{{ JSON.stringify(form, null, 2) }}</pre>
            </div>
        </form>
    </div>

    <script>
        const { createApp, ref, reactive, computed } = Vue;

        createApp({
            setup() {
                const form = reactive({
                    name: '{{ old('name', '') }}',
                    email: '{{ old('email', '') }}',
                    age: {{ old('age', 'null') }},
                    role: '{{ old('role', '') }}',
                    interests: @json(old('interests', [])),
                    password: '',
                    password2: '',
                    comment: '{{ old('comment', '') }}',
                    agree: {{ old('agree') ? 'true' : 'false' }}
                });

                const touched = reactive({
                    name: false,
                    email: false,
                    age: false,
                    role: false,
                    interests: false,
                    password: false,
                    password2: false,
                    comment: false,
                    agree: false
                });

                const debugMode = ref(true);

                // правила валидации
                const errors = computed(() => {
                    return {
                        name: form.name.length >= 2 ? '' : 'Имя должно быть не короче 2 символов!',
                        email: /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email) ? '' : 'Это не похоже на охотническую почту!',
                        age: form.age && form.age >= 16 ? '' : 'Мы принимаем охотников только от 18 лет!',
                        role: form.role ? '' : 'Выбери хотя бы одно направление!',
                        interests: form.interests.length > 0 ? '' : 'Выбери хотя бы одно направление!',
                        password: form.password.length >= 8 ? '' : 'Пароль должен быть не менее 8 символов!',
                        password2: form.password === form.password2 ? '' : 'Пароли не совпадают!',
                        agree: form.agree ? '' : 'Ты должен принять правила охотников за привидениями!!'
                    };
                });

                const isValid = computed(() => Object.values(errors.value).every(e => e === ''));

                function onBlur(field) {
                    touched[field] = true;
                }

                function inputClass(field) {
                    if (!touched[field]) return '';
                    return errors.value[field] ? 'is-invalid' : 'is-valid';
                }

                function onSubmit(e) {
                    Object.keys(touched).forEach(k => touched[k] = true);
                    
                    if (!isValid.value) {
                        e.preventDefault();
                        alert(' Есть ошибки в заявке! Проверь все поля перед отправкой ');
                    }
                }

                return {
                    form,
                    touched,
                    errors,
                    debugMode,
                    onBlur,
                    inputClass,
                    onSubmit
                };
            }
        }).mount('#app');
    </script>
</body>
</html>